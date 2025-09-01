<?php if (!$verDocumento) { ?>
<div class="mdl-grid">
	<div class="mdl-cell mdl-cell--12-col mdl-cell--middle">
		<h4>El Documento no puede ser mostrado, porque no pertenece a su empresa.</h4>
	</div>
</div>
<script type="text/javascript">
	var startPage = function() {
		// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
		$("#Session_Modulo").text('<?= $SessionModulo ?>');
	}
</script>
<?php } else { ?>
<div class="mdl-grid mdl-grid--no-margin_ext">
	<style>
		fieldset {
			margin-bottom: 16px !important;
		}
	</style>

	<!--Pruebaaa-->
	<?php if ($rsDcnDocumento['dcu_version'] == 2) { ?>
	<div class="mdl-cell mdl-cell--8-col">
		<h4 class="mdl-typography--text-left">
			<button id="VD_btnNextNuevo" type="button" data-direccion="next"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">keyboard_arrow_left</i>
			</button>
			<button id="VD_btnPreviousNuevo" type="button" data-direccion="previous"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">keyboard_arrow_right</i>
			</button>
			
			<?php if ($rsOrdenPago['op_estado'] != constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>
			
				<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>	
				
					<?php if ($rsDcnDocumento['dcu_usu_id_propietario'] == $idUsuarioSesion || $supervisorPropietario == 1 || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
						
						<button type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" 
							id="VD_btnLevantarBloqueoDocumento">
							<i class='material-icons'>lock_outline</i> Levantar Bloqueo
						</button>
						
					<?php } ?>
					
				<?php } else { ?>
				
					<?php if ($rsDcnDocumento['dcu_usu_id_propietario'] == $idUsuarioSesion || $supervisorPropietario == 1 || $tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR')) { ?>
					
						<button type="button"
								class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" 
								id="VD_btnAgregarBloqueoDocumento">
								<i class='material-icons'>lock_outline</i> Bloquear
						</button>
					
					<?php } ?>
					
				<?php } ?>
				
			<?php } ?>
			
			

			<?php if ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_REGISTRADO')) { ?>
				
				
				<?php if ($rsFondo['fon_fot_id'] != 3) { ?>
					<?php if ($rsDcnDocumento['dcu_usu_id_propietario'] == $idUsuarioSesion) { ?>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnIngresarDocumentoNuevo">
						<i class="material-icons">check_circle</i> Ingresar
					</button>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS')) { ?>

			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_INGRESADO')) { ?>
			
				<?php if ($rsFondo['fon_fot_id'] != 3) { ?>
					<?php if ($supervisorPropietario == 1) { ?>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnAprobarDocumentoNuevo"><i class="material-icons">check_circle</i> Aprobar</button>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnDesaprobarDocumentoNuevo"><i class="material-icons">cancel</i> Desaprobar</button>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_APROBADO')) { ?>
			
				<?php if ($rsDcnDocumento['dcu_loc_id'] == constant('ID_LOCALIDAD_LIMA')) { ?>
					<?php if ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_FINANCIERO')) { ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
						<button type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnVerificarDocumentoNuevo"><i class="material-icons">check_circle</i> Verificar</button>
						<?php } ?>
					<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS')) { ?>
						<?php if ($rsFondo['fon_fot_id'] != 3) { ?>
							<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
							<button type="button"
								class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnProgramarDocumentoNuevo"><i class="material-icons">check_circle</i> Programar</button>
							<button type="button"
								class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnAnularDocumentoNuevo"><i class="material-icons">cancel</i> Anular</button>
							<?php } ?>
						<?php } ?>
					<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS')) { ?>
						<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_OTRO_DOCUMENTO')) { ?>
							<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
							<button type="button"
								class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnVerificarDocumentoNuevo"><i class="material-icons">check_circle</i> Verificar</button>
							<?php } ?>
						<?php } else { ?>
							<?php if ($rsFondo['fon_fot_id'] != 3) { ?>
							<button type="button"
								class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnProgramarDocumentoNuevo"><i class="material-icons">check_circle</i> Programar</button>
							<?php } ?>
						<?php } ?>
					<?php } ?>
				<?php } else { ?>
					<?php if ($rsFondo['fon_fot_id'] != 3) { ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR_PLANTA')) { ?>
							<?php if ($rsDcnDocumento['dcu_cdo_id'] != constant('ID_CLASIFICACION_NOTAS')) { ?>
							<button type="button"
								class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnAprobarAdmDocumentoNuevo"><i class="material-icons">check_circle</i> Aprobar-Adm</button>
							<button type="button"
								class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnDesaprobarAdmDocumentoNuevo"><i class="material-icons">cancel</i> Desaprobar-Adm</button>
							<?php } ?>
						<?php } ?>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO')) { ?>
			
			<?php if ($rsFondo['fon_fot_id'] != 3) { ?>
			<?php if ($rsDcnDocumento['dcu_usu_id_propietario'] == $idUsuarioSesion) { ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnIngresarDocumentoNuevo"><i class="material-icons">check_circle</i> Ingresar</button>
			<?php } ?>
			<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM')) { ?>
			
				<?php if ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_FINANCIERO')) { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnVerificarDocumentoNuevo"><i class="material-icons">check_circle</i> Verificar</button>
					<?php } ?>
				<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS')) { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnProgramarDocumentoNuevo"><i class="material-icons">check_circle</i> Programar</button>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnAnularDocumentoNuevo"><i class="material-icons">cancel</i> Anular</button>
					<?php } ?>
				<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS')) { ?>
					<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_OTRO_DOCUMENTO')) { ?>
								<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
								<button type="button"
									class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
									id="VD_btnVerificarDocumentoNuevo"><i class="material-icons">check_circle</i> Verificar</button>
								<?php } ?>
					<?php } else { ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
						<button type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnProgramarDocumentoNuevo"><i class="material-icons">check_circle</i> Programar</button>
						<?php } ?>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM')) { ?>
			
			<?php if ($supervisorPropietario == 1) { ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnAprobarDocumentoNuevo"><i class="material-icons">check_circle</i> Aprobar</button>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnDesaprobarDocumentoNuevo"><i class="material-icons">cancel</i> Desaprobar</button>
			<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_VERIFICADO')) { ?>
			
				<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
					<?php if ($supervisorContador == 1 && $rsDcnDocumento['dcu_dfp_id'] != constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnProgramarDocumentoNuevo"><i class="material-icons">check_circle</i> Programar</button>
					<button type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnCancelarDocumentoNuevo"><i class="material-icons">cancel</i> Cancelar</button>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_CANCELADO')) { ?>
			
			<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnVerificarDocumentoNuevo"><i class="material-icons">check_circle</i> Verificar</button>
			<?php } ?>
			<?php } elseif ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>

			<?php } ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnVerDocMat"><i class="material-icons">folder</i>Ver Doc. Matriz</button>
		</h4>
	</div>
	<?php } else { ?>
	<div class="mdl-cell mdl-cell--8-col">
		<h4 class="mdl-typography--text-left">
			<button id="VD_btnNext" type="button" data-direccion="next"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">keyboard_arrow_left</i>
			</button>
			<button id="VD_btnPrevious" type="button" data-direccion="previous"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">keyboard_arrow_right</i>
			</button>

			<?php if ($rsDcnDocumento['dcu_cdo_id'] != constant('ID_CLASIFICACION_NOTAS')) { ?>
			<button id="VD_btnAdjuntarNotas" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">remove_red_eye</i> Ver notas
			</button>
			<?php } ?>

			<?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_REGISTRADO')) { ?>
			<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
			<button id="VD_btnLibroCompras" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">library_add</i> Libro compras
			</button>
			<?php } ?>
			<?php if ($rsDcnDocumento['dcu_usu_id_propietario'] == $idUsuarioSesion) { ?>
			<button id="VD_btnEditarDocumento" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">edit</i> Editar
			</button>
			<?php if ($rsFondo['fon_fot_id'] != 3) { ?>
			<button id="VD_btnIngresarDocumento" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">check_circle</i> Ingresar
			</button>
			<?php } ?>
			<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS')) { ?>
			<button id="VD_btnFraccionarDocumento" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">view_week</i> Fraccionamiento
			</button>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_INGRESADO')) { ?>
			<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
			<button id="VD_btnLibroCompras" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">library_add</i> Libro compras
			</button>
			<?php } ?>
			<?php if ($supervisorPropietario == 1) { ?>
			<button id="VD_btnEditarDocumento" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">edit</i> Editar
			</button>
			<button id="VD_btnAprobarDocumento" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">check_circle</i> Aprobar
			</button>
			<button id="VD_btnDesaprobarDocumento" type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
				<i class="material-icons">cancel</i> Desaprobar
			</button>
			<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_APROBADO')) { ?>
				<?php if ($rsDcnDocumento['dcu_loc_id'] == constant('ID_LOCALIDAD_LIMA')) { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
					<button id="VD_btnLibroCompras" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">library_add</i> Libro compras
					</button>
					<?php } ?>
					<?php if ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS')) { ?>
						<?php if ($supervisorContador == 1 && $rsDcnDocumento['dcu_dfp_id'] != constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
						<button id="VD_btnProgramarDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">check_circle</i> Programar
						</button>
						<button id="VD_btnAnularDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">cancel</i> Anular
						</button>
						<?php } ?>
					<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_FINANCIERO')) { ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
						<button id="VD_btnCalculosContables" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">spellcheck</i> Aplicar régimen
						</button>
						<button id="VD_btnVerificarDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">check_circle</i> Verificar
						</button>
						<button id="VD_btnAnularDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">cancel</i> Anular
						</button>
						<?php } ?>
					<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS')) { ?>
						<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_OTRO_DOCUMENTO')) { ?>
							<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
							<button id="VD_btnCalculosContables" type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">spellcheck</i> Aplicar régimen
							</button>
							<button id="VD_btnVerificarDocumento" type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">check_circle</i> Verificar
							</button>
							<button id="VD_btnAnularDocumento" type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">cancel</i> Anular
							</button>
							<?php } ?>
						<?php } else { ?>
							<?php if ($supervisorContador == 1 && $rsDcnDocumento['dcu_dfp_id'] != constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
							<button id="VD_btnProgramarDocumento" type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">check_circle</i> Programar
							</button>
							<button id="VD_btnAnularDocumento" type="button"
							class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
							<i class="material-icons">cancel</i> Anular
							</button>
							<?php } ?>
						<?php } ?>
					<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_INTERNO')) { ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
						<button id="VD_btnVerificarDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">check_circle</i> Verificar
						</button>
						<button id="VD_btnAnularDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">cancel</i> Anular
						</button>
						<?php } ?>
					<?php } ?>
				<?php } else { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR_PLANTA')) { ?>
						<?php if ($rsDcnDocumento['dcu_cdo_id'] != constant('ID_CLASIFICACION_NOTAS')) { ?>
						<button id="VD_btnAprobarAdmDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">check_circle</i> Aprobar-Adm
						</button>
						<button id="VD_btnDesaprobarAdmDocumento" type="button"
						class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">cancel</i> Desaprobar-Adm
						</button>
						<?php } ?>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO')) { ?>
			<?php if ($rsDcnDocumento['dcu_usu_id_propietario'] == $idUsuarioSesion) { ?>
			
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnEditarDocumento"><i class="material-icons">edit</i> Editar</button>
			<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM')) { ?>
				<?php if ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS')) { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnLibroCompras"><i class="material-icons">library_add</i> Libro compras</button>
						<?php if ($supervisorContador == 1 && $rsDcnDocumento['dcu_dfp_id'] != constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
						<?php } ?>
					<?php } ?>
				<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_FINANCIERO')) { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnLibroCompras"><i class="material-icons">library_add</i> Libro compras</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnCalculosContables"><i class="material-icons">spellcheck</i> Aplicar régimen</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnVerificarDocumento"><i class="material-icons">check_circle</i> Verificar</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
					<?php } ?>
				<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS')) { ?>
					<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_OTRO_DOCUMENTO')) { ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnLibroCompras"><i class="material-icons">library_add</i> Libro compras</button>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnCalculosContables"><i class="material-icons">spellcheck</i> Aplicar régimen</button>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnVerificarDocumento"><i class="material-icons">check_circle</i> Verificar</button>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
						<?php } ?>
					<?php } else { ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
							<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
							id="VD_btnLibroCompras"><i class="material-icons">library_add</i> Libro compras</button>
							<?php if ($supervisorContador == 1 && $rsDcnDocumento['dcu_dfp_id'] != constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
								<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
								<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
								id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
							<?php } ?>
						<?php } ?>
					<?php } ?>
				<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_INTERNO')) { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnVerificarDocumento"><i class="material-icons">check_circle</i> Verificar</button>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM')) { ?>
				<?php if ($supervisorPropietario == 1) { ?>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnAprobarDocumento"><i class="material-icons">check_circle</i> Aprobar</button>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnDesaprobarDocumento"><i class="material-icons">cancel</i> Desaprobar</button>
				<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_VERIFICADO')) { ?>
				<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnLibroCompras"><i class="material-icons">library_add</i> Libro compras</button>
				<?php } ?>
				<?php if ($rsDcnDocumento['dcu_usu_id_propietario'] == $idUsuarioSesion) { ?>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnFraccionarDocumento"><i class="material-icons">view_week</i> Fraccionamiento</button>
				<?php } ?>
				<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
					<?php if ($supervisorContador == 1 && $rsDcnDocumento['dcu_dfp_id'] != constant('ID_FORMA_PAGO_EFECTIVO')) { ?>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnCalculosContables"><i class="material-icons">spellcheck</i> Aplicar régimen</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnProgramarDocumento"><i class="material-icons">check_circle</i> Programar</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnCancelarDocumento"><i class="material-icons">cancel</i> Cancelar</button>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_ANULADO')) { ?>
				<?php if ($rsDcnDocumento['dcu_loc_id'] == constant('ID_LOCALIDAD_LIMA')) { ?>
					<?php if ($supervisorPropietario == 1) { ?>
						
					<?php } ?>
				<?php } else { ?>
					<?php if ($tipoUsuario == constant('ID_USUARIO_ADMINISTRADOR_PLANTA')) { ?>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnAprobarAdmDocumento"><i class="material-icons">check_circle</i> Aprobar</button>
						<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
						id="VD_btnDesaprobarAdmDocumento"><i class="material-icons">cancel</i> Desaprobar</button>
					<?php } ?>
				<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_CANCELADO')) { ?>
				<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnCalculosContables"><i class="material-icons">spellcheck</i> Aplicar régimen</button>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnVerificarDocumento"><i class="material-icons">check_circle</i> Verificar</button>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnAnularDocumento"><i class="material-icons">cancel</i> Anular</button>
				<?php } ?>
			<?php } elseif ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>
				<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR') && $rsDcnDocumento['dcu_tdo_id'] == 3) { ?>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnCalculosContables"><i class="material-icons">spellcheck</i> Aplicar régimen</button>
				<?php } ?>
				<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnLibroCompras"><i class="material-icons">library_add</i> Libro compras</button>
				<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnFraccionarDocumento"><i class="material-icons">view_week</i> Fraccionamiento</button>
			<?php } ?>
			<?php if ($permisoFormatear) { ?>
				<?php if ($formatear) { ?>
					<button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="VD_btnFormatearDocumento"><i class="exclamation triangle icon"></i> Formatear Documento</button>
				<?php } ?>
			<?php } ?>
		</h4>
	</div>
	<?php } ?>
	<!--Finnnnn-->
	<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
		<h4 class="mdl-typography--text-right">
			<?php if ($rsDcnDocumento['dcu_version'] == 2) { ?>
			<?php if ($rsOrdenPago['op_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnDescargarConstanciaNuevo"> <i class="material-icons">get_app</i> Constancia de pago</button>
			<?php } ?>
			<?php } else { ?>
			<?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_PAGADO')) { ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnDescargarConstancia"> <i class="material-icons">get_app</i> Constancia de pago</button>
			<?php } ?>
			<?php } ?>
			<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA_MOVILIDAD')) { ?>
				<?php if ($rsDcnDocumento['dcu_estado'] >= constant('DCN_DOCUMENTO_ESTADO_ID_APROBADO')) { ?>
					<button type="button" id="VR_btnImprimirPlanillaMovilidad" 
					class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
						<i class="material-icons">picture_as_pdf</i>
					Generar PDF
					</button>
				<?php } ?>
			<?php } ?>
			<?php if ($rsDcnDocumento['nota_credito']) { ?>

				<a class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				href="https://sistemaerp.pacificfreezing.pe/#documentos/ver-documento/<?= $rsDcnDocumento['nota_credito'] ?>" _blank
				><i class="material-icons">remove_red_eye</i> Nota de Crédito</a>

			<?php } ?>

			<?php if ($rsDcnDocumento['nota_debito']) { ?>

				<a class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				href="https://sistemaerp.pacificfreezing.pe/#documentos/ver-documento/<?= $rsDcnDocumento['nota_debito'] ?>" _blank
				><i class="material-icons">remove_red_eye</i> Nota de Débito</a>

			<?php } ?>
			
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnDescargarXml" <?php if ($rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '') { ?> disabled
				<?php } ?>><i class="material-icons">get_app</i> Descargar xml</button>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnVistaPrevia" <?php if ($rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] == '') { ?> disabled
				<?php } ?>><i class="material-icons">remove_red_eye</i> Vista Previa</button>
			<?php if ($rsDcnDocumento['dcu_version'] == 2) { ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnVolverNuevo"> <i class="material-icons">arrow_back</i>Volver</button>
			<?php } else { ?>
			<button type="button"
				class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
				id="VD_btnVolver"> <i class="material-icons">arrow_back</i>Volver</button>
			<?php } ?>
		</h4>
	</div>

	<?php if ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_FINANCIERO') && $rsDcnDocumento['dcu_version'] == 2) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">
			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?> &boxh; Serie: <?= $rsDcnDocumento['dcu_serie_numero'] ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class=" mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR RUC:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Cliente</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Documento</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
					<p>
						<?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
						<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)
					</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FORMA DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<!--AGREGADO PARA IMPORTE TOTAL-->
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE FACTURA:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_neto'] ?></p>
					<!--<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsOrdenPago['op_importe'] ?></p>-->
				</div>
				<!--FINNN-->

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NOTA CRÉDITO / DÉBITO:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') { ?> 
						<p style="color: #2EA40C; font-weight: bold;">
							CONTIENE <?php if ($rsDcnDocumento['importe_nc'] != 0) { ?> -<?= $rsDcnDocumento['importe_nc'] ?> <?php } else { ?> +<?= $rsDcnDocumento['importe_nd'] ?> <?php } ?>
						</p>
					<?php } else { ?>
						<p style="color: red; font-weight: bold;"> NO CONTIENE </p>
					<?php } ?>
					
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>LETRA / FACTURA NEGOCIABLE:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_MANUAL')) { ?>
					<p style="color: red; font-weight: bold;"> NO APLICA </p>
					<?php } else { ?>
					<?php if ($rsDcnDocumento['dcu_contiene'] == 1) { ?>
					<p style="color: red; font-weight: bold;"> NO CONTIENE </p>
					<?php } elseif ($rsDcnDocumento['dcu_contiene'] == 2) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> LETRA </p>
					<?php } elseif ($rsDcnDocumento['dcu_contiene'] == 3) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> FACTURA NEGOCIABLE </p>
					<?php } ?>
					<?php } ?>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small>
						<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_ELECTRONICA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>ESTADO SUNAT:</strong></small></p>
					<p><?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '') { ?>
						<?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> <?php } else { ?>
					<p style="color: red; font-weight: bold;"> <?php } ?>
						<?= $rsDcnDocumentoSunat['dcs_consulta_xml_description'] ?></p> <?php } else { ?> No contiene.
					<?php } ?>
					</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>ESTADO CDR:</strong></small></p>
					<p><?php if ($rsDcnDocumentoSunat['dcs_contenido_cdr_description'] != '') { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						<?= $rsDcnDocumentoSunat['dcs_contenido_cdr_description'] ?>
					</p> <?php } else { ?> - - - <?php } ?></p>
				</div>
				<?php } ?>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información de la orden de pago</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>HORA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
				</div>

				<!--AGREGADO PARA FECH, VENCIMIENTO Y SEM PROGR VENC-->
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA DE PROGRAMACIÓN ORDEN:</strong></small>
					<p><?= $rsOrdenPago['op_fecha_venc_format'] ?></p>
				</div>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA PROGRAMACIÓN ORDEN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_pdi_id'] != '' && $rsDcnDocumento['dcu_pdi_id'] != 0) { ?>
						<?= $rsPeriodoSemanaIsoSustentoOrden['pdi_numero'] ?> (<?= $rsPeriodoSemanaIsoOrdenInicio ?> -
						<?= $rsPeriodoSemanaIsoOrdenFin ?>) <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?> </p>
				</div>
				<!--FINNNNNN-->

				<?php if ($rsFondoDetalle != '') { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CÓDIGO FONDO:</strong></small></p>
					<p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer"
							data-idfondo="<?= $rsFondoDetalle['fod_fon_id'] ?>"
							data-idfondodetalle="<?= $rsFondoDetalle['fod_id'] ?>"><?= $rsFondo['fon_codigo'] ?></a></p>
				</div>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA SUSTENTO:</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoSustento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] ?> -
						<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] ?>)</p>
				</div>
				<?php } else { ?>
				<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
				<?php } ?>
			</fieldset>
			
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone ui segments horizontal stackable raised">
                <legend class="ui tiny header" style="margin: 0;">
                    <i class="tasks icon"></i>
                    <div class="content">
                        <span class="ui text">Padrones Sunat</span>
                    </div>
              </legend>
        
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatcontribuyente) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">BUEN CONTRIBUYENTE</span></div>
                                    <div class="description"><?php if ($PadronSunatcontribuyente) { ?> <?= $PadronSunatcontribuyente['pad_sunt_cont_fecha_inicio'] ?> - <?= $PadronSunatcontribuyente['pad_sunt_cont_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatRetenedor) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">AGENTE RETENEDOR</span></div>
                                    <div class="description"><?php if ($PadronSunatRetenedor) { ?> <?= $PadronSunatRetenedor['pad_sunt_ret_fecha_inicio'] ?> - <?= $PadronSunatRetenedor['pad_sunt_ret_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatPercepcionVentaInterna) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">AGENTE PERCEPCION VENTA INTERNA</span></div>
                                    <div class="description"><?php if ($PadronSunatPercepcionVentaInterna) { ?> <?= $PadronSunatPercepcionVentaInterna['pad_sunt_pvi_fecha_inicio'] ?> - <?= $PadronSunatPercepcionVentaInterna['pad_sunt_pvi_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatPercepcion) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">AGENTE PERCEPCION</span></div>
                                    <div class="description"><?php if ($PadronSunatPercepcion) { ?> <?= $PadronSunatPercepcion['pad_sunt_per_fecha_inicio'] ?> - <?= $PadronSunatPercepcion['pad_sunt_per_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                
            </fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<!--<div class="supporting-text"></div>-->
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">
			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>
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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaOrdenesAcciones)) { ?>
				<?php foreach ($listaPersonaOrdenesAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['opa_comentario'] != '') { ?>
					<div id="<?= $personaAccion['opa_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['opa_comentario'] ?>">
						<?= $personaAccion['opa_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['opa_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['opa_fecha_registro_format'] ?> a las
						<?= $personaAccion['opa_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_FINANCIERO') && $rsDcnDocumento['dcu_version'] == 1) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">
			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?> &boxh; Serie: <?= $rsDcnDocumento['dcu_serie_numero'] ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR RUC:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Cliente</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del comprobante de pago</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
						<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FORMA DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE FACTURA:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_neto'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FRACCIONAMIENTO:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS')) { ?> <p
						style="color: #2EA40C; font-weight: bold;"> SI APLICA <?php } else { ?>
					<p style="color: red; font-weight: bold;"> NO APLICA <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NOTA CRÉDITO / DÉBITO:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') { ?> 
						<p style="color: #2EA40C; font-weight: bold;">
							CONTIENE <?php if ($rsDcnDocumento['importe_nc'] != 0) { ?> -<?= $rsDcnDocumento['importe_nc'] ?> <?php } else { ?> +<?= $rsDcnDocumento['importe_nd'] ?> <?php } ?>
						</p>
					<?php } else { ?>
						<p style="color: red; font-weight: bold;"> NO CONTIENE </p>
					<?php } ?>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>LETRA / FACTURA NEGOCIABLE:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_MANUAL')) { ?>
					<p style="color: red; font-weight: bold;"> NO APLICA </p>
					<?php } else { ?>
					<?php if ($rsDcnDocumento['dcu_contiene'] == 1) { ?>
					<p style="color: red; font-weight: bold;"> NO CONTIENE </p>
					<?php } elseif ($rsDcnDocumento['dcu_contiene'] == 2) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> LETRA </p>
					<?php } elseif ($rsDcnDocumento['dcu_contiene'] == 3) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> FACTURA NEGOCIABLE </p>
					<?php } ?>
					<?php } ?>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small>
						<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>

				<?php if ($rsFondoDetalle != '') { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CÓDIGO FONDO:</strong></small></p>
					<p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer"
							data-idfondo="<?= $rsFondoDetalle['fod_fon_id'] ?>"
							data-idfondodetalle="<?= $rsFondoDetalle['fod_id'] ?>"><?= $rsFondo['fon_codigo'] ?></a></p>
				</div>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA SUSTENTO:</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoSustento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] ?> -
						<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] ?>)</p>
				</div>
				<?php } else { ?>
				<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
				<?php } ?>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_ELECTRONICA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>ESTADO SUNAT:</strong></small></p>
					<p><?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '') { ?>
						<?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> <?php } else { ?>
					<p style="color: red; font-weight: bold;"> <?php } ?>
						<?= $rsDcnDocumentoSunat['dcs_consulta_xml_description'] ?></p> <?php } else { ?> No contiene.
					<?php } ?>
					</p>
				</div>

				<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>ESTADO CDR:</strong></small></p>
					<p><?php if ($rsDcnDocumentoSunat['dcs_contenido_cdr_description'] != '') { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						<?= $rsDcnDocumentoSunat['dcs_contenido_cdr_description'] ?>
					</p> <?php } else { ?> - - - <?php } ?></p>
				</div>
				<?php } ?>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información adicional</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>HORA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS')) { ?>
					<p style="color: red; font-weight: bold;"> NO APLICA </p> <?php } else { ?>
					<?php if ($rsDcnDocumento['dcu_pdi_id'] != '' && $rsDcnDocumento['dcu_pdi_id'] != 0) { ?>
					<?= $rsPeriodoSemanaIsoProgramacion['pdi_numero'] ?>
					(<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] ?> -
					<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] ?>) <?php } else { ?> <p
						style="color: red;">No contiene.</p> <?php } ?> <?php } ?></p>
				</div>
			</fieldset>
			
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone ui teal segments horizontal stackable raised">
                <legend class="ui tiny header" style="margin: 0;">
                    <i class="tasks icon"></i>
                    <div class="content">
                        <span class="ui text">Padrones Sunat</span>
                    </div>
              </legend>
        
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatcontribuyente) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">BUEN CONTRIBUYENTE</span></div>
                                    <div class="description"><?php if ($PadronSunatcontribuyente) { ?> <?= $PadronSunatcontribuyente['pad_sunt_cont_fecha_inicio'] ?> - <?= $PadronSunatcontribuyente['pad_sunt_cont_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatRetenedor) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">AGENTE RETENEDOR</span></div>
                                    <div class="description"><?php if ($PadronSunatRetenedor) { ?> <?= $PadronSunatRetenedor['pad_sunt_ret_fecha_inicio'] ?> - <?= $PadronSunatRetenedor['pad_sunt_ret_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatPercepcionVentaInterna) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">AGENTE PERCEPCION VENTA INTERNA</span></div>
                                    <div class="description"><?php if ($PadronSunatPercepcionVentaInterna) { ?> <?= $PadronSunatPercepcionVentaInterna['pad_sunt_pvi_fecha_inicio'] ?> - <?= $PadronSunatPercepcionVentaInterna['pad_sunt_pvi_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui segment basic">
                        <div class="ui relaxed divided list">
                            <div class="item">
                                <i class="large <?php if ($PadronSunatPercepcion) { ?> green check <?php } else { ?> red times <?php } ?> icon"></i>
                                <div class="content">
                                    <div class="header"><span class="ui text blue">AGENTE PERCEPCION</span></div>
                                    <div class="description"><?php if ($PadronSunatPercepcion) { ?> <?= $PadronSunatPercepcion['pad_sunt_per_fecha_inicio'] ?> - <?= $PadronSunatPercepcion['pad_sunt_per_resolucion'] ?> <?php } else { ?> --- <?php } ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                
            </fieldset>

			<?php if ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2) { ?>
			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>RÉGIMEN:</strong></small></p>
				<p>DETRACCIÓN</p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>PORCENTAJE:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>MONTO PORCENTAJE:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>IMPORTE NETEADO:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
			</div>
			<?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3) { ?>
			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>RÉGIMEN:</strong></small></p>
				<p>RETENCIÓN</p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>NÚMERO PAGO:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_nro_pago'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>IMPORTE:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_monto_pago'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>PORCENTAJE:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>MONTO PORCENTAJE:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>MONTO NETEADO:</strong></small></p>
				<p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
			</div>
			<?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4) { ?>
			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>RÉGIMEN:</strong></small></p>
				<p>PERCEPCIÓN</p>
			</div>
			<?php } ?>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>

			<div id="ListadoItem"></div>

		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
			<div
				class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarCuenta" title="Mis cuentas"><i class="material-icons">search</i>M. cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarOtrasCuentas" title="Otras cuentas"><i class="material-icons">search</i>O.
					cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnAgregarCuenta" title="Agregar cuentas"><i class="material-icons">add</i>A.
					cuentas</button>
			</div>
			<?php } ?>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>CUENTA DE PAGO:</strong></small></p>

				<div class="row" id="DA_contentListaCuentasBancarias">
					<?php if ($rsDocumentoCuentas != '') { ?>
					<?php foreach ($rsDocumentoCuentas as $itemCuenta) { ?>
					<div class="card">
						<div class="media media--80x80 float-right">
							<img class="img-space" src="<?= $itemCuenta['efi_url_imagen'] ?>" alt="" width="50">
						</div>
						<div class="primary-title">
							<div class="primary-text"><?= $itemCuenta['efi_nombre_legal'] ?></div>
							<div class="secondary-text"><?= $itemCuenta['efi_nombre_comercial'] ?></div>
						</div>
						<?php if ($itemCuenta['dre_tipo'] == 2) { ?>
						<div class="supporting-text"><strong>CCI</strong>:
							<?= $itemCuenta['drc_codigo_cuenta_interbancaria'] ?></div>
						<?php } else { ?>
						<div class="supporting-text">
							<?php if ($itemCuenta['drc_numero_cuenta'] == '') { ?>
							<strong> No tiene número de cuenta </strong>
							<?php } else { ?>
							<strong>Nro. Cta.</strong>: <?= $itemCuenta['drc_numero_cuenta'] ?>
							<?php } ?>
						</div>
						<?php } ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
						<div class="actions">
							<div class="action-icons">
								<i class="material-icons action-icon DA_btnQuitarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>"
									title="Quitar la cuenta asignada">remove_circle_outline</i>
								<i class="material-icons action-icon DA_btnEditarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Editar esta cuenta">edit</i>
								<i class="material-icons action-icon DA_btnEliminarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Eliminar la cuenta">delete</i>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
					<?php } else { ?>
					<p>No hay cuentas agregadas al documento:</p>
					<?php } ?>
				</div>
			</div>

			<div>
				<p><small><strong>Datos adicionales:</strong></small></p>
				<div class="ui fluid blue icon button" onclick="modalActualizarInformacionDocumento(<?= $rsDcnDocumento['dcu_id'] ?>);"><i class="plus icon"></i>Actualizar Información</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaAcciones)) { ?>
				<?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['dca_fecha_registro_format'] ?> a las
						<?= $personaAccion['dca_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_INTERNO')) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>EMPRESA RUC:</strong></small></p>
				<p><?= $rsEmpresa['emp_ruc'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>EMPRESA NOMBRE:</strong></small></p>
				<p><?= $rsEmpresa['emp_nombre'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>EMPRESA DIRECCIÓN:</strong></small></p>
				<p><?= $rsEmpresa['emp_direccion'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>EMPRESA AREA:</strong></small></p>
				<p><?= $rsEmpresaArea['ema_area'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>EMPRESA LOCALIDAD:</strong></small></p>
				<p><?= $rsLocalidad['loc_nombre'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>FECHA REGISTRO:</strong></small></p>
				<p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HORA REGISTRO:</strong></small></p>
				<p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>TIPO DE PAGO:</strong></small></p>
				<p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
				<p style="color: red;">No contiene.</p> <?php } ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>FORMA DE PAGO:</strong></small></p>
				<p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
				<p style="color: red;">No contiene.</p> <?php } ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>IMPORTE TOTAL:</strong></small></p>
				<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></p>
			</div>

			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
				<p><?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS')) { ?>
				<p style="color: red; font-weight: bold;"> NO APLICA </p> <?php } else { ?>
				<?php if ($rsDcnDocumento['dcu_pdi_id'] != '' && $rsDcnDocumento['dcu_pdi_id'] != 0) { ?>
				<?= $rsPeriodoSemanaIsoProgramacion['pdi_numero'] ?>
				(<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] ?> -
				<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] ?>) <?php } else { ?> <p
					style="color: red;">No contiene.</p> <?php } ?> <?php } ?></p>
			</div>

			<?php if ($rsFondoDetalle != '') { ?>
			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>CÓDIGO FONDO:</strong></small></p>
				<p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer"
						data-idfondo="<?= $rsFondoDetalle['fod_fon_id'] ?>"
						data-idfondodetalle="<?= $rsFondoDetalle['fod_id'] ?>"><?= $rsFondo['fon_codigo'] ?></a></p>
			</div>
			<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>SEMANA SUSTENTO:</strong></small></p>
				<p><?= $rsPeriodoSemanaIsoSustento['pdi_numero'] ?>
					(<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] ?> -
					<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] ?>)</p>
			</div>
			<?php } else { ?>
			<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
			<?php } ?>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col">
				<table class="mdl-data-table mdl-js-data-table" width="100%">
					<thead>
						<tr>
							<th class="mdl-data-table__cell--non-numeric" colspan="3" style="text-align: center;">FECHA
								DE GASTO</th>
							<th class="mdl-data-table__cell--non-numeric" colspan="2" style="text-align: center;">
								DESPLAZAMIENTO</th>
							<th class="mdl-data-table__cell--non-numeric" colspan="2" style="text-align: center;">MONTO
								GASTADO POR:</th>
						</tr>
						<tr>
							<th class="mdl-data-table__cell--non-numeric" nowrap>DIA</th>
							<th class="mdl-data-table__cell--non-numeric" nowrap>MES</th>
							<th class="mdl-data-table__cell--non-numeric" nowrap>AÑO</th>
							<th class="mdl-data-table__cell--non-numeric" nowrap>MOTIVO</th>
							<th class="mdl-data-table__cell--non-numeric" nowrap>DESTINO</th>
							<th class="mdl-data-table__cell--non-numeric" nowrap>VIAJE</th>
							<th class="mdl-data-table__cell--non-numeric" nowrap>DIA</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($listaDocumentoDetalle as $itemDocumentoDetalle) { ?>
						<tr>
							<td class="mdl-data-table__cell--non-numeric" nowrap>
								
								<b style="color: green;"><?= $itemDocumentoDetalle['ddd_movilidad_fecha_gasto_dia'] ?></b></td>
							<td class="mdl-data-table__cell--non-numeric" nowrap>
								<b style="color: green;"><?= $itemDocumentoDetalle['ddd_movilidad_fecha_gasto_mes'] ?></b></td>
							<td class="mdl-data-table__cell--non-numeric" nowrap>
								<b style="color: green;"><?= $itemDocumentoDetalle['ddd_movilidad_fecha_gasto_año'] ?></b></td>
							<td class="mdl-data-table__cell--non-numeric">
								<b style="color: blue;"><?= $itemDocumentoDetalle['ddd_movilidad_motivo_desplazamiento'] ?></b></td>
							<td class="mdl-data-table__cell--non-numeric">
								<b style="color: blue;"><?= $itemDocumentoDetalle['ddd_movilidad_destino'] ?></b></td>
							<td class="mdl-data-table__cell--non-numeric" nowrap><b style="color: red;"><?= $rsTipoMoneda['tim_simbolo'] ?>
								<?= $itemDocumentoDetalle['ddd_movilidad_importe_gastado'] ?></b></td>
							<td class="mdl-data-table__cell--non-numeric">
								<b style="color: red;"><?= $itemDocumentoDetalle['ddd_movilidad_importe_gastado_dia'] ?></b></td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
		<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
	</div>
	
	

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
			<div
				class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarCuenta" title="Mis cuentas"><i class="material-icons">search</i>M. cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarOtrasCuentas" title="Otras cuentas"><i class="material-icons">search</i>O.
					cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnAgregarCuenta" title="Agregar cuentas"><i class="material-icons">add</i>A.
					cuentas</button>
			</div>
			<?php } ?>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>CUENTA DE PAGO:</strong></small></p>

				<div class="row" id="DA_contentListaCuentasBancarias">
					<?php if ($rsDocumentoCuentas != '') { ?>
					<?php foreach ($rsDocumentoCuentas as $itemCuenta) { ?>
					<div class="card">
						<div class="media media--80x80 float-right">
							<img class="img-space" src="<?= $itemCuenta['efi_url_imagen'] ?>" alt="" width="50">
						</div>
						<div class="primary-title">
							<div class="primary-text"><?= $itemCuenta['efi_nombre_legal'] ?></div>
							<div class="secondary-text"><?= $itemCuenta['efi_nombre_comercial'] ?></div>
						</div>
						<?php if ($itemCuenta['dre_tipo'] == 2) { ?>
						<div class="supporting-text"><strong>CCI</strong>:
							<?= $itemCuenta['drc_codigo_cuenta_interbancaria'] ?></div>
						<?php } else { ?>
						<div class="supporting-text">
							<?php if ($itemCuenta['drc_numero_cuenta'] == '') { ?>
							<strong> No tiene número de cuenta </strong>
							<?php } else { ?>
							<strong>Nro. Cta.</strong>: <?= $itemCuenta['drc_numero_cuenta'] ?>
							<?php } ?>
						</div>
						<?php } ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
						<div class="actions">
							<div class="action-icons">
								<i class="material-icons action-icon DA_btnQuitarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>"
									title="Quitar la cuenta asignada">remove_circle_outline</i>
								<i class="material-icons action-icon DA_btnEditarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Editar esta cuenta">edit</i>
								<i class="material-icons action-icon DA_btnEliminarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Eliminar la cuenta">delete</i>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
					<?php } else { ?>
					<p>No hay cuentas agregadas al documento:</p>
					<?php } ?>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaAcciones)) { ?>
				<?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['dca_fecha_registro_format'] ?> a las
						<?= $personaAccion['dca_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS') && $rsDcnDocumento['dcu_version'] == 2) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR RUC:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Cliente</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Documento</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
						<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FORMA DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE TOTAL:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsOrdenPago['op_importe'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NÚMERO SUMINISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_numero_suministro'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NÚMERO RECIBO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_numero_recibo'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PERIODO FACTURACIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_periodo_facturacion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>REFERENCIA:</strong></small></p>
					<p>
						<?php if ($rsDcnDocumento['dcu_referencia'] != '') { ?>
						<?= $rsDcnDocumento['dcu_referencia'] ?>
						<?php } else { ?>
						No contiene.
						<?php } ?>
					</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NOTA CRÉDITO / DÉBITO:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') { ?> <p style="color: #2EA40C; font-weight: bold;">
						CONTIENE
						<?php } else { ?>
					<p style="color: red; font-weight: bold;"> NO CONTIENE <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>
				
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información de la orden de pago</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>HORA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA DE PROGRAMACIÓN ORDEN:</strong></small>
					<p><?= $rsOrdenPago['op_fecha_venc_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA PROGRAMACIÓN ORDEN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_pdi_id'] != '' && $rsDcnDocumento['dcu_pdi_id'] != 0) { ?>
						<?= $rsPeriodoSemanaIsoSustentoOrden['pdi_numero'] ?> (<?= $rsPeriodoSemanaIsoOrdenInicio ?> -
						<?= $rsPeriodoSemanaIsoOrdenFin ?>) <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<!--<div class="supporting-text"></div>-->
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaOrdenesAcciones)) { ?>
				<?php foreach ($listaPersonaOrdenesAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['opa_comentario'] != '') { ?>
					<div id="<?= $personaAccion['opa_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['opa_comentario'] ?>">
						<?= $personaAccion['opa_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['opa_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['opa_fecha_registro_format'] ?> a las
						<?= $personaAccion['opa_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_SERVICIOS_PUBLICOS') && $rsDcnDocumento['dcu_version'] == 1) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR RUC:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Cliente</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del comprobante de pago</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
						<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FORMA DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE TOTAL:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NÚMERO SUMINISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_numero_suministro'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NÚMERO RECIBO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_numero_recibo'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PERIODO FACTURACIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_periodo_facturacion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>REFERENCIA:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_referencia'] != '') { ?> <?= $rsDcnDocumento['dcu_referencia'] ?> <?php } else { ?>
						No
						contiene. <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NOTA CRÉDITO / DÉBITO:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') { ?> <p style="color: #2EA40C; font-weight: bold;">
						CONTIENE
						<?php } else { ?>
					<p style="color: red; font-weight: bold;"> NO CONTIENE <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>

				<?php if ($rsFondoDetalle != '') { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CÓDIGO FONDO:</strong></small></p>
					<p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer"
							data-idfondo="<?= $rsFondoDetalle['fod_fon_id'] ?>"
							data-idfondodetalle="<?= $rsFondoDetalle['fod_id'] ?>"><?= $rsFondo['fon_codigo'] ?></a></p>
				</div>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA SUSTENTO:</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoSustento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] ?> -
						<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] ?>)</p>
				</div>
				<?php } else { ?>
				<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
				<?php } ?>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información adicional</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>HORA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS')) { ?>
					<p style="color: red; font-weight: bold;"> NO APLICA </p> <?php } else { ?>
					<?php if ($rsDcnDocumento['dcu_pdi_id'] != '' && $rsDcnDocumento['dcu_pdi_id'] != 0) { ?>
					<?= $rsPeriodoSemanaIsoProgramacion['pdi_numero'] ?>
					(<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] ?> -
					<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] ?>) <?php } else { ?> <p
						style="color: red;">No contiene.</p> <?php } ?> <?php } ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<!--<div class="supporting-text"></div>-->
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
			<div
				class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarCuenta" title="Mis cuentas"><i class="material-icons">search</i>M. cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarOtrasCuentas" title="Otras cuentas"><i class="material-icons">search</i>O.
					cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnAgregarCuenta" title="Agregar cuentas"><i class="material-icons">add</i>A.
					cuentas</button>
			</div>
			<?php } ?>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>CUENTA DE PAGO:</strong></small></p>

				<div class="row" id="DA_contentListaCuentasBancarias">
					<?php if ($rsDocumentoCuentas != '') { ?>
					<?php foreach ($rsDocumentoCuentas as $itemCuenta) { ?>
					<div class="card">
						<div class="media media--80x80 float-right">
							<img class="img-space" src="<?= $itemCuenta['efi_url_imagen'] ?>" alt="" width="50">
						</div>
						<div class="primary-title">
							<div class="primary-text"><?= $itemCuenta['efi_nombre_legal'] ?></div>
							<div class="secondary-text"><?= $itemCuenta['efi_nombre_comercial'] ?></div>
						</div>
						<?php if ($itemCuenta['dre_tipo'] == 2) { ?>
						<div class="supporting-text"><strong>CCI</strong>:
							<?= $itemCuenta['drc_codigo_cuenta_interbancaria'] ?></div>
						<?php } else { ?>
						<div class="supporting-text">
							<?php if ($itemCuenta['drc_numero_cuenta'] == '') { ?>
							<strong> No tiene número de cuenta </strong>
							<?php } else { ?>
							<strong>Nro. Cta.</strong>: <?= $itemCuenta['drc_numero_cuenta'] ?>
							<?php } ?>
						</div>
						<?php } ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
						<div class="actions">
							<div class="action-icons">
								<i class="material-icons action-icon DA_btnQuitarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>"
									title="Quitar la cuenta asignada">remove_circle_outline</i>
								<i class="material-icons action-icon DA_btnEditarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Editar esta cuenta">edit</i>
								<i class="material-icons action-icon DA_btnEliminarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Eliminar la cuenta">delete</i>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
					<?php } else { ?>
					<p>No hay cuentas agregadas al documento:</p>
					<?php } ?>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaAcciones)) { ?>
				<?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['dca_fecha_registro_format'] ?> a las
						<?= $personaAccion['dca_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS') && $rsDcnDocumento['dcu_version'] == 2) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?> <?php if ($rsDcnDocumento['dcu_numero'] != '') { ?> &boxh;
					Número: <?= $rsDcnDocumento['dcu_numero'] ?> <?php } ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<?php if ($rsDcnDocumento['dcu_tdo_id'] != constant('ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO')) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DOC. IDENTIDAD:</strong></small>
					<p><?php if ($rsDcnDocumento['dcu_rte_numero'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_numero'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p><?php if ($rsDcnDocumento['dcu_rte_nombre'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_rte_direccion'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_direccion'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_rte_estado'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_estado'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_rte_condicion'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_condicion'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>
			</fieldset>
			<?php } ?>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Cliente</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Documento</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
						<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FORMA DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE TOTAL:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsOrdenPago['op_importe'] ?></p>
				</div>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CÓDIGO CDA:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_codigo_cda'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NRO. SOLICITUD:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_numero_recibo'] != '') { ?> <?= $rsDcnDocumento['dcu_numero_recibo'] ?>
						<?php } else { ?>
					<p>- - -</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NRO. SUCE:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_numero_suce'] != '') { ?> <?= $rsDcnDocumento['dcu_numero_suce'] ?>
						<?php } else { ?>
					<p>- - -</p> <?php } ?></p>
				</div>
				<?php } ?>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_TRIBUTO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO MOTIVO:</strong></small></p>
					<p><?php if ($rsDcnTipoMotivo['dtm_descripcion'] != '') { ?> <?= $rsDcnTipoMotivo['dtm_descripcion'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>
				<?php } ?>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_OTRO_DOCUMENTO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PORCENTAJE IGV:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_porcentaje_igv'] != '') { ?> <?= $rsDcnDocumento['dcu_porcentaje_igv'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO PORCENTAJE IGV:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_monto_porcentaje_igv'] != '') { ?>
						<?= $rsDcnDocumento['dcu_monto_porcentaje_igv'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>
				<?php } ?>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>REFERENCIA:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_referencia'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_referencia'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_referencia'] ?>">
						<?= $rsDcnDocumento['dcu_referencia'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small>
						<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>
			</fieldset>

			<?php if ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Régimen</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>RÉGIMEN:</strong></small></p>
					<p>DETRACCIÓN</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE NETEADO:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
				</div>
			</fieldset>
			<?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Régimen</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>RÉGIMEN:</strong></small></p>
					<p>RETENCIÓN</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NÚMERO PAGO:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_nro_pago'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_monto_pago'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO NETEADO:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
				</div>
			</fieldset>
			<?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Régimen</legend>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>RÉGIMEN:</strong></small></p>
					<p>PERCEPCIÓN</p>
				</div>
			</fieldset>
			<?php } ?>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información de la orden de pago</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA DE PROGRAMACIÓN ORDEN:</strong></small>
					<p><?= $rsOrdenPago['op_fecha_venc_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA PROGRAMACIÓN ORDEN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_pdi_id'] != '' && $rsDcnDocumento['dcu_pdi_id'] != 0) { ?>
						<?= $rsPeriodoSemanaIsoSustentoOrden['pdi_numero'] ?> (<?= $rsPeriodoSemanaIsoOrdenInicio ?> -
						<?= $rsPeriodoSemanaIsoOrdenFin ?>) <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<!--<div class="supporting-text"></div>-->
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaOrdenesAcciones)) { ?>
				<?php foreach ($listaPersonaOrdenesAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['opa_comentario'] != '') { ?>
					<div id="<?= $personaAccion['opa_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['opa_comentario'] ?>">
						<?= $personaAccion['opa_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['opa_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['opa_fecha_registro_format'] ?> a las
						<?= $personaAccion['opa_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_OTROS') && $rsDcnDocumento['dcu_version'] == 1) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?> <?php if ($rsDcnDocumento['dcu_numero'] != '') { ?> &boxh;
					Número: <?= $rsDcnDocumento['dcu_numero'] ?> <?php } ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<?php if ($rsDcnDocumento['dcu_tdo_id'] != constant('ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO')) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DOC. IDENTIDAD:</strong></small>
					<p><?php if ($rsDcnDocumento['dcu_rte_numero'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_numero'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p><?php if ($rsDcnDocumento['dcu_rte_nombre'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_rte_direccion'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_direccion'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_rte_estado'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_estado'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_rte_condicion'] != '') { ?> <?= $rsDcnDocumento['dcu_rte_condicion'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>
			</fieldset>
			<?php } ?>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Cliente</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del comprobante de pago</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA VENCIMIENTO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_vencimiento_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA (FECHA VENCIMIENTO):</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoVencimiento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] ?> -
						<?= $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] ?>)</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FORMA DE PAGO:</strong></small></p>
					<p><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE TOTAL:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></p>
				</div>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CÓDIGO CDA:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_codigo_cda'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NRO. SOLICITUD:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_numero_recibo'] != '') { ?> <?= $rsDcnDocumento['dcu_numero_recibo'] ?>
						<?php } else { ?>
					<p>- - -</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NRO. SUCE:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_numero_suce'] != '') { ?> <?= $rsDcnDocumento['dcu_numero_suce'] ?>
						<?php } else { ?>
					<p>- - -</p> <?php } ?></p>
				</div>
				<?php } ?>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_TRIBUTO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO MOTIVO:</strong></small></p>
					<p><?php if ($rsDcnTipoMotivo['dtm_descripcion'] != '') { ?> <?= $rsDcnTipoMotivo['dtm_descripcion'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>
				<?php } ?>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_FACTURA_NO_DOMICILIADA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_OTRO_DOCUMENTO')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PORCENTAJE IGV:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_porcentaje_igv'] != '') { ?> <?= $rsDcnDocumento['dcu_porcentaje_igv'] ?>
						<?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO PORCENTAJE IGV:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_monto_porcentaje_igv'] != '') { ?>
						<?= $rsDcnDocumento['dcu_monto_porcentaje_igv'] ?> <?php } else { ?>
					<p style="color: red;">No contiene.</p> <?php } ?></p>
				</div>
				<?php } ?>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>REFERENCIA:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_referencia'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_referencia'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_referencia'] ?>">
						<?= $rsDcnDocumento['dcu_referencia'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small>
						<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>

				<?php if ($rsFondoDetalle != '') { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CÓDIGO FONDO:</strong></small></p>
					<p><a class="btn-flat VD_btnVerFondo" style="cursor: pointer"
							data-idfondo="<?= $rsFondoDetalle['fod_fon_id'] ?>"
							data-idfondodetalle="<?= $rsFondoDetalle['fod_id'] ?>"><?= $rsFondo['fon_codigo'] ?></a></p>
				</div>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA SUSTENTO:</strong></small></p>
					<p><?= $rsPeriodoSemanaIsoSustento['pdi_numero'] ?>
						(<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] ?> -
						<?= $rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] ?>)</p>
				</div>
				<?php } else { ?>
				<div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone"></div>
				<?php } ?>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información adicional</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SEMANA PROGRAMACIÓN:</strong></small></p>
					<p><?php if ($rsDcnDocumento['dcu_estado'] == constant('DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS')) { ?>
					<p style="color: red; font-weight: bold;"> NO APLICA </p> <?php } else { ?>
					<?php if ($rsDcnDocumento['dcu_pdi_id'] != '' && $rsDcnDocumento['dcu_pdi_id'] != 0) { ?>
					<?= $rsPeriodoSemanaIsoProgramacion['pdi_numero'] ?>
					(<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] ?> -
					<?= $rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] ?>) <?php } else { ?> <p
						style="color: red;">No contiene.</p> <?php } ?> <?php } ?></p>
				</div>
			</fieldset>

			<?php if ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 2) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Régimen</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>RÉGIMEN:</strong></small></p>
					<p>DETRACCIÓN</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE NETEADO:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
				</div>
			</fieldset>
			<?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 3) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Régimen</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>RÉGIMEN:</strong></small></p>
					<p>RETENCIÓN</p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>NÚMERO PAGO:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_nro_pago'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_monto_pago'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO PORCENTAJE:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_monto_pct'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO NETEADO:</strong></small></p>
					<p><?= $rsDcnDocumentoRegimen['drc_importe_total'] ?></p>
				</div>
			</fieldset>
			<?php } elseif ($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == 4) { ?>
			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Régimen</legend>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>RÉGIMEN:</strong></small></p>
					<p>PERCEPCIÓN</p>
				</div>
			</fieldset>
			<?php } ?>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<!--<div class="supporting-text"></div>-->
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
			<div
				class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-left">
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarCuenta" title="Mis cuentas"><i class="material-icons">search</i>M. cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnBuscarOtrasCuentas" title="Otras cuentas"><i class="material-icons">search</i>O.
					cuentas</button>
				<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
					id="DA_btnAgregarCuenta" title="Agregar cuentas"><i class="material-icons">add</i>A.
					cuentas</button>
			</div>
			<?php } ?>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>CUENTA DE PAGO:</strong></small></p>

				<div class="row" id="DA_contentListaCuentasBancarias">
					<?php if ($rsDocumentoCuentas != '') { ?>
					<?php foreach ($rsDocumentoCuentas as $itemCuenta) { ?>
					<div class="card">
						<div class="media media--80x80 float-right">
							<img class="img-space" src="<?= $itemCuenta['efi_url_imagen'] ?>" alt="" width="50">
						</div>
						<div class="primary-title">
							<div class="primary-text"><?= $itemCuenta['efi_nombre_legal'] ?></div>
							<div class="secondary-text"><?= $itemCuenta['efi_nombre_comercial'] ?></div>
						</div>
						<?php if ($itemCuenta['dre_tipo'] == 2) { ?>
						<div class="supporting-text"><strong>CCI</strong>:
							<?= $itemCuenta['drc_codigo_cuenta_interbancaria'] ?></div>
						<?php } else { ?>
						<div class="supporting-text">
							<?php if ($itemCuenta['drc_numero_cuenta'] == '') { ?>
							<strong> No tiene número de cuenta </strong>
							<?php } else { ?>
							<strong>Nro. Cta.</strong>: <?= $itemCuenta['drc_numero_cuenta'] ?>
							<?php } ?>
						</div>
						<?php } ?>
						<?php if ($tipoUsuario == constant('ID_USUARIO_GERENCIAL') || $tipoUsuario == constant('ID_USUARIO_FINANCIERO')) { ?>
						<div class="actions">
							<div class="action-icons">
								<i class="material-icons action-icon DA_btnQuitarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>"
									title="Quitar la cuenta asignada">remove_circle_outline</i>
								<i class="material-icons action-icon DA_btnEditarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Editar esta cuenta">edit</i>
								<i class="material-icons action-icon DA_btnEliminarCuenta" role="button"
									data-id="<?= $itemCuenta['dre_id'] ?>" title="Eliminar la cuenta">delete</i>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
					<?php } else { ?>
					<p>No hay cuentas agregadas al documento:</p>
					<?php } ?>
				</div>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaAcciones)) { ?>
				<?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['dca_fecha_registro_format'] ?> a las
						<?= $personaAccion['dca_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_NOTAS') && $rsDcnDocumento['dcu_version'] == 2) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?> &boxh; Serie: <?= $rsDcnDocumento['dcu_serie_numero'] ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR RUC:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Cliente</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Documento</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_CREDITO_MANUAL')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO NOTA CRÉDITO:</strong></small></p>
					<p><?= $rsFctTipoNotaCredito['tnc_descripcion'] ?></p>
				</div>
				<?php } else { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO NOTA DÉBITO:</strong></small></p>
					<p><?= $rsFctTipoNotaDebito['tnd_descripcion'] ?></p>
				</div>
				<?php } ?>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE TOTAL:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsOrdenPago['op_importe'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SALDO APLICABLE:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_aplicable'] ?></p>
				</div>

				<?php if ($rsDcnDocumento['dcu_importe_aplicado'] != '') { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO APLICADO:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_aplicado'] ?></p>
				</div>
				<?php } ?>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA') || $rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA')) { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>ESTADO SUNAT:</strong></small></p>
					<p><?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '') { ?>
						<?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> <?php } else { ?>
					<p style="color: red; font-weight: bold;"> <?php } ?>
						<?= $rsDcnDocumentoSunat['dcs_consulta_xml_description'] ?></p> <?php } else { ?> No contiene.
					<?php } ?>
					</p>
				</div>
				<?php } ?>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>
				
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información adicional</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>HORA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
				</div>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>Factura:</strong></small></p>
					<p><b> <?php if ($rsDcnDocumento['factura']) { ?> <a _blank href="https://sistemaerp.pacificfreezing.pe/#documentos/ver-documento/<?= $rsDcnDocumento['factura'] ?>" ><?= $rsDcnDocumento['factura'] ?></a> <?php } else { ?> - <?php } ?></b></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<!--<div class="supporting-text"></div>-->
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<hr>
			</div>

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaOrdenesAcciones)) { ?>
				<?php foreach ($listaPersonaOrdenesAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['opa_comentario'] != '') { ?>
					<div id="<?= $personaAccion['opa_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['opa_comentario'] ?>">
						<?= $personaAccion['opa_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['opa_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['opa_fecha_registro_format'] ?> a las
						<?= $personaAccion['opa_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } elseif ($rsDcnDocumento['dcu_cdo_id'] == constant('ID_CLASIFICACION_NOTAS') && $rsDcnDocumento['dcu_version'] == 1) { ?>
	<div
		class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-left">
					Documento N° <?= $rsDcnDocumento['dcu_id'] ?> &boxh; Serie: <?= $rsDcnDocumento['dcu_serie_numero'] ?>
				</h4>
			</div>

			<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<h4 class="mdl-typography--text-right">
					<?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
				</h4>
			</div>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR RUC:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_numero'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR NOMBRE:</strong></small>
					<p> <?= $rsDcnDocumento['dcu_rte_nombre'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR DIRECCIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_direccion'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR ESTADO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_rte_estado'] ?> </p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>EMISOR CONDICIÓN:</strong></small></p>
					<p> <?= $rsDcnDocumento['dcu_rte_condicion'] ?> </p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del Emisor</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE RUC:</strong></small></p>
					<p><?= $rsEmpresa['emp_ruc'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE NOMBRE:</strong></small></p>
					<p><?= $rsEmpresa['emp_nombre'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE DIRECCIÓN:</strong></small></p>
					<p><?= $rsEmpresa['emp_direccion'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE AREA:</strong></small></p>
					<p><?= $rsEmpresaArea['ema_area'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>CLIENTE LOCALIDAD:</strong></small></p>
					<p><?= $rsLocalidad['loc_nombre'] ?></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información del documento</legend>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == 15 || $rsDcnDocumento['dcu_tdo_id'] == 16) { ?>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO NOTA CRÉDITO:</strong></small></p>
					<p><?= $rsFctTipoNotaCredito['tnc_descripcion'] ?></p>
				</div>
				<?php } else { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>TIPO NOTA DÉBITO:</strong></small></p>
					<p><?= $rsFctTipoNotaDebito['tnd_descripcion'] ?></p>
				</div>
				<?php } ?>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA EMISIÓN:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_emision_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>IMPORTE TOTAL:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>SALDO APLICABLE:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_aplicable'] ?></p>
				</div>

				<?php if ($rsDcnDocumento['dcu_importe_aplicado'] != '') { ?>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>MONTO APLICADO:</strong></small></p>
					<p><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe_aplicado'] ?></p>
				</div>
				<?php } ?>

				<?php if ($rsDcnDocumento['dcu_tdo_id'] == 15 || $rsDcnDocumento['dcu_tdo_id'] == 17) { ?>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>ESTADO SUNAT:</strong></small></p>
					<p><?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_description'] != '') { ?>
						<?php if ($rsDcnDocumentoSunat['dcs_consulta_xml_code'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;"> <?php } else { ?>
					<p style="color: red; font-weight: bold;"> <?php } ?>
						<?= $rsDcnDocumentoSunat['dcs_consulta_xml_description'] ?></p> <?php } else { ?> No contiene.
					<?php } ?>
					</p>
				</div>
				<?php } ?>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>OBSERVACIONES:</strong></small></p>
					<?php if ($rsDcnDocumento['dcu_observacion'] != '') { ?>
					<div id="<?= $rsDcnDocumento['dcu_observacion'] ?>" class="icon material-icons">mail</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $rsDcnDocumento['dcu_observacion'] ?>">
						<?= $rsDcnDocumento['dcu_observacion'] ?></div>
					<?php } else { ?>
					<h6>- - -</h6>
					<?php } ?>
				</div>
				
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>BLOQUEO:</strong></small>
					<?php if ($rsDcnDocumento['dcu_bloqueo'] == 1) { ?>
					<p style="color: #2EA40C; font-weight: bold;">
						ACTIVO
					</p>
					<?php } else { ?>
					<p style="color: red; font-weight: bold;">
						INACTIVO
					</p>
					<?php } ?>
				</div>
				
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Información adicional</legend>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>FECHA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></p>
				</div>

				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>HORA REGISTRO:</strong></small></p>
					<p><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></p>
				</div>
				<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<p><small><strong>Factura:</strong></small></p>
					<p><b> <?php if ($rsDcnDocumento['factura']) { ?> <a _blank href="https://sistemaerp.pacificfreezing.pe/#documentos/ver-documento/<?= $rsDcnDocumento['factura'] ?>" ><?= $rsDcnDocumento['factura'] ?></a> <?php } else { ?> - <?php } ?></b></p>
				</div>
			</fieldset>

			<fieldset class="mdl-grid mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
				<legend>Archivos adjuntos</legend>

				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<?php if (empty($rsDocumentoArchivo)) { ?>
					<p style="color: red; font-weight: bold;">NO HAY ARCHIVOS</p>
					<?php } else { ?>
					<div class="mdl-grid mdl-grid--no-margin_ext">
						<?php foreach ($rsDocumentoArchivo as $archivo) { ?>
						<div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
							<div class="card" <?php if (($archivo['dca_cambio_xml'] == 1)) { ?>
								style="background-color: #FFF4D2;" <?php } ?>>
								<center>
									<div class="primary-title">
										<?php if ($archivo['tia_nombre'] != '') { ?>
										<div class="primary-text">
											<u><strong><?= $archivo['tia_nombre'] ?>:
													<?= $archivo['dca_codigo'] ?></strong></u>
											<?php if ($archivo['dca_observacion'] != '') { ?>
											<a id="tt<?= $archivo['dca_id'] ?>" class="">[+]</a>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
												for="tt<?= $archivo['dca_id'] ?>"><?= $archivo['dca_observacion'] ?></div>
											<?php } ?>
										</div>
										<?php } ?>
										<?php if (($archivo['dca_fecha_registro'] != '')) { ?>
										<strong><?= $archivo['dca_fecha_registro'] ?></strong>
										<?php } ?>
										<div class="secondary-text">
											<?= $archivo['dca_nombre'] ?>.<?= $archivo['dca_extension'] ?>
										</div>
									</div>
									<!--<div class="supporting-text"></div>-->
									<div class="actions border-top">
										<div class="action-buttons">
											<a class="mdl-button mdl-js-button mdl-button--icon"
												href="/svc/get-file/documentos-<?= $rsDcnDocumento['dcu_emp_id'] ?>-adjunto-archivo_<?= $archivo['dca_id'] ?>.<?= $archivo['dca_extension'] ?>"
												data-nombrearchivo="<?= $archivo['file'] ?>" target="_blank">
												<i class="material-icons">get_app</i>
											</a>
											<a class="mdl-button mdl-js-button mdl-button--icon VD_btnVerArchivo"
												data-idarchivo="<?= $archivo['dca_id'] ?>">
												<i class="material-icons">remove_red_eye</i>
											</a>
										</div>
									</div>
								</center>
							</div>
						</div>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</fieldset>
		</div>
	</div>

	<div
		class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
		<div class="mdl-grid mdl-grid--no-margin_ext">

			<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
				<p><small><strong>HISTORIAL DE ACCIONES:</strong></small></p>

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
							<?= $rsPersonaCreador['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $rsPersonaCreador['dca_tipo_registrado'] ?> el</strong></small>
						<?= $rsPersonaCreador['dcu_fecha_registro_format'] ?> a las
						<?= $rsPersonaCreador['dcu_hora_registro_format'] ?>
					</span>
					</span>
				</div>

				<?php if (!empty($listaPersonaAcciones)) { ?>
				<?php foreach ($listaPersonaAcciones as $personaAccion) { ?>
				<div class="mdl-list__item mdl-list__item--three-line">
					<span class="mdl-list__item-primary-content">
						<?php if ($personaAccion['prs_foto_perfil'] == 1) { ?>
						<i class="material-icons mdl-list__item-avatar"
							style="background: url(/svc/img/x40/fotoperfil_foto-<?= $personaAccion['prs_id'] ?>.png) center center;"></i>
						<?php } else { ?>
						<i class="material-icons mdl-list__item-avatar">person</i>
						<?php } ?>
						<span><?= $personaAccion['prs_nombres_format'] ?>
							<?= $personaAccion['prs_apellido_paterno_format'] ?>
							<?= $personaAccion['prs_apellido_materno_format'] ?></span>
						
					<?php if ($personaAccion['dca_comentario'] != '') { ?>
					<div id="<?= $personaAccion['dca_comentario'] ?>" class="icon material-icons">textsms</div>
					<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large"
						for="<?= $personaAccion['dca_comentario'] ?>">
						<?= $personaAccion['dca_comentario'] ?>
					</div>
					<?php } ?>
					<span class="mdl-list__item-text-body">
						<small><strong><?= $personaAccion['dca_tipo_format'] ?> el</strong></small>
						<?= $personaAccion['dca_fecha_registro_format'] ?> a las
						<?= $personaAccion['dca_hora_registro_format'] ?>
					</span>
					</span>
				</div>
				<?php } ?>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } ?>
	<form action="/documentos/wsg/procesos-ver-documento/contenido-ver-archivo/" method="POST" target="_blank"
		id="formVistaPrevia">
		<input type="hidden" name="idArchivo" id="idArchivo">
	</form>
</div>


<div class="ui basic modal">
	<h3 class="ui icon inverted header">
	  <i class="exclamation triangle icon" style="visibility: visible;"></i>
	  <div class="content">
	    <div id="modal_proceso">Aprobar Documento</div>
	    <div class="sub header">Verificación del proceso.</div>
	  </div>
	</h3>
	<div class="content">
		<div class="ui horizontal card" style="width: 100%;">
		  <div class="content">
		  	<div class="header"><?= $rsPersonaCreador['prs_nombres_format'] ?> <?= $rsPersonaCreador['prs_apellido_paterno_format'] ?> <?= $rsPersonaCreador['prs_apellido_materno_format'] ?>, Ingreso los siguientes gastos.</div>
		    <div class="meta">
		      <span class="category">Detalles:</span>
		    </div>
		    <div class="description">
		      <table class="ui basic table">
				  <thead>
				    <tr>
				      <th>EMPRESA RUC</th>
				      <th>EMPRESA NOMBRE</th>
				      <th>EMPRESA DIRECCION</th>
				      <th>EMPRESA AREA</th>
				      <th>EMPRESA LOCALIDAD</th>
				    </tr>
				  </thead>
				  <tbody>
				    <tr>
				      <td><?= $rsEmpresa['emp_ruc'] ?></td>
				      <td><?= $rsEmpresa['emp_nombre'] ?></td>
				      <td><?= $rsEmpresa['emp_direccion'] ?></td>
				      <td><?= $rsEmpresaArea['ema_area'] ?></td>
				      <td><?= $rsLocalidad['loc_nombre'] ?></td>
				    </tr>
				  </tbody>
				  <thead>
				    <tr>
				      <th>FECHA REGISTRO</th>
				      <th>HORA REGISTRO</th>
				      <th>TIPO PAGO</th>
				      <th>FORMA PAGO</th>
				      <th>IMPORTE TOTAL</th>
				      
				    </tr>
				  </thead>
				  <tbody>
				    <tr>
				      <td><?= $rsDcnDocumento['dcu_fecha_recepcion_format'] ?></td>
				      <td><?= $rsDcnDocumento['dcu_hora_recepcion_format'] ?></td>
				      <td><?php if ($rsDcnTipoPago['dtp_nombre'] != '') { ?> <?= $rsDcnTipoPago['dtp_nombre'] ?> <?php } else { ?> <p style-"color: red;">No contiene.</p> <?php } ?></td>
				      <td><?php if ($rsDcnFormaPago['dfp_nombre'] != '') { ?> <?= $rsDcnFormaPago['dfp_nombre'] ?> <?php } else { ?> <p style-"color: red;">No contiene.</p> <?php } ?></td>
				      <td style="color: red;"><?= $rsTipoMoneda['tim_simbolo'] ?> <?= $rsDcnDocumento['dcu_importe'] ?></td>
				    </tr>
				  </tbody>
				</table>
		    </div>
		  </div>
		</div>
		<h4 class="ui horizontal left aligned divider inverted header" style="background: transparent;">
		  <i class="exclamation icon" style="visibility: visible;"></i>
		  Conforme con los datos y gastos ingresados?
		</h4>
	</div>
	<div class="actions">
		<div class="ui red basic cancel inverted button">
			<i class="remove icon"></i>
			No
		</div>
		<div class="ui green ok inverted button">
			<i class="checkmark icon"></i>
			Si
		</div>
	</div>
</div>




<div class="ui large modal" id="modalActualizarInformacionDocumento" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none; padding-top: 0;">

		<h5 class="ui dividing header">Datos a Actualizar</h5>

		<form class="ui form" id="formActualizarInformacionDocumento">

			<input type="hidden" name="dcu_id" data-validation="empty">

			<div class="two fields">
				<div class="required field">
					<select id="TipoDocumento" class="ui tiny vertically fitted raised segment" name="dcu_type" data-validation="empty" data-error="Seleccione Tipo"></select>
				</div>
				<div class="required field">
					<select id="DestinoOperacion" class="ui tiny vertically fitted raised segment" name="dcu_destino" data-validation="empty" data-error="Seleccione Destino Operación"></select>
				</div>
			</div>

			<div class="two fields">
				<div class="required field">
					<select id="CuentaContable" class="ui tiny vertically fitted raised segment" name="dcu_cuenta_contable" data-validation="empty" data-error="Seleccione Cuenta Contable"></select>
				</div>
			</div>

			

		</form>

	</div>
	<div class="actions">
		<div class="right actions">
			<div class="ui green ok button">
				<i class="save icon"></i>Registrar
			</div>
		</div>
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
	
</div>

<div class="ui large modal" id="modalRegistroItem" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
    <div class="header">
       Modificar Item
    </div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">



        <!--<div class="ui raised horizontal fluid card">
            <div class="content">
                <div class="ui right floated green small label">Activo</div>
                <div class="header" id="itemHeader">Small Header</div>
                <div class="description">
                    <div class="ui blue basic label" id="itemUnidad">Unidad: </div>
                    <div class="ui blue basic label" id="ItemCantidad">Cantidad: </div>
                </div>
            </div>
            <div class="extra content">
                <span class="left floated like">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemPrecioUnitario"><i class="dollar sign icon"></i> Precio Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorUnitario"><i class="dollar sign icon"></i> Valor Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorVenta"><i class="dollar sign icon"></i> Valor Venta: </div>
                    </div>
              
                </span>

                <span class="right floated star">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemIgv"><i class="percent icon"></i> IGV: </div>
                        <div class="ui basic teal label" id="itemTipoAfectacion">Tipo Afectación: </div>
                    </div>

                </span>
            </div>
        </div>-->

        <h5 class="ui horizontal left aligned divider header" style="background: transparent;">
            <i class="caret square down outline icon"></i>
            Actualizar Datos
        </h5>

        <form class="ui form" id="formActualizarItem">

            <input type="hidden" name="dcu_item_id" data-validation="" data-optional="true" data-error="Seleccione Item" placeholder="Item...">
            <input type="hidden" name="dcu_item__dcu_id" value="<?= $rsDcnDocumento['dcu_id'] ?>" data-validation="empty" data-error="Seleccione Documento" placeholder="Documento...">

            <div class="required field">
                <label>Descripción</label>
                <div class="ui fluid input">
                    <input type="text" name="dcu_item_descripcion" data-validation="empty" placeholder="Descripción...">
                </div>
            </div>

            <div class="two fields">
                <div class="required field">
                    <label>Unidad</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_unidad" data-validation="empty" placeholder="Unidad...">
                    </div>
                </div>
                <div class="required field">
                    <label>Cantidad</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_cantidad" data-validation="empty" placeholder="Cantidad...">
                    </div>
                </div>
            </div>

            <div class="three fields">
                <div class="required field">
                    <label>Valor Unitario</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_valor_unitario" data-validation="empty" placeholder="Valor Unitario...">
                    </div>
                </div>
                <div class="required field">
                    <label>Precio Unitario</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_precio_unitario" data-validation="empty" placeholder="Precio Unitario...">
                    </div>
                </div>
                <div class="required field">
                    <label>Valor Venta</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_valor_venta" data-validation="empty" placeholder="Valor Venta...">
                    </div>
                </div>
            </div>

            <div class="two fields">
                <div class="required field">
                    <label>IGV</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_igv" data-validation="empty" placeholder="IGV...">
                    </div>
                </div>
                <div class="required field">
                    <label>Tipo Afectación IGV</label>
                    <div class="ui fluid input">
                        <input type="text" name="dcu_item_tipo_afectacion" data-validation="empty" placeholder="Tipo Afectación IGV...">
                    </div>
                </div>
            </div>

             <h5 class="ui horizontal left aligned divider header" style="background: transparent;">
                <i class="caret square down outline icon"></i>
                Asignar Datos
            </h5>

            <div class="two fields">
                <div class="required field">
                    <select id="CuentaDocumento" class="ui tiny vertically fitted raised segment" name="dcu_item__cnt_id" data-validation="empty" data-error="Seleccione Cuenta"></select>
                </div>
                <div class="required field">
                    <select id="CentroCostos" class="ui tiny vertically fitted raised segment" name="dcu_item__ecc_id" data-validation="empty" data-error="Seleccionar Centro de Costo"></select>
                </div>
            </div>

            <div class="field">
                <button type="submit" class="ui fluid blue right labeled icon button"> <i class="plus icon"></i> Actualizar Datos </button>
            </div>

        </form>

	</div>
	<div class="actions">
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
	
</div>

<div class="ui large modal" id="modalVerItem" style="max-height: 100%;">
	<i class="close icon"></i>
	<div class="ui inverted dimmer">
		<div class="ui text loader">Cargando...</div>
	</div>
    <div class="header">
       Ver Item
    </div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">

        <div class="ui raised horizontal fluid card">
            <div class="content">
                <div class="ui right floated green small label">Activo</div>
                <div class="header" id="itemHeader">Small Header</div>
                <div class="description">
                    <div class="ui blue basic label" id="itemUnidad">Unidad: </div>
                    <div class="ui blue basic label" id="ItemCantidad">Cantidad: </div>
                </div>
            </div>
            <div class="extra content">
                <span class="left floated like">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemPrecioUnitario"><i class="dollar sign icon"></i> Precio Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorUnitario"><i class="dollar sign icon"></i> Valor Unitario: </div>
                        <div class="ui basic teal icon label" id="itemValorVenta"><i class="dollar sign icon"></i> Valor Venta: </div>
                    </div>
              
                </span>

                <span class="right floated star">

                    <div class="ui labels">
                        <div class="ui basic teal icon label" id="itemIgv"><i class="percent icon"></i> IGV: </div>
                        <div class="ui basic teal label" id="itemTipoAfectacion">Tipo Afectación: </div>
                    </div>

                </span>
            </div>
        </div>

	</div>
	<div class="actions">
		<div class="left actions">
			<div class="ui red cancel inverted button">
				<i class="times icon"></i>Cerrar
			</div>
		</div>
	</div>
	
</div>

<script type="text/javascript">
	document.cookie = "ordenpago=<?= $rsOrdenPago['op_id'] ?>";

	var _token = "<?= $token ?>";
	var _idDocumento = "<?= $rsDcnDocumento['dcu_id'] ?>";
	var _ruc = "<?= $rsDcnDocumento['dcu_rte_numero'] ?>";
	var _NombreArchivo = "<?= $rsDcnDocumentoSunat['dcs_nombre_archivo_xml'] ?>";

	console.log('<?= $tipoUsuario ?>');

	var startPage = function() {

		TableKendo({
            variable: 'Item',
            input: $("#ListadoItem"),
            height: 500,
            url: '/documentos/wsg/procesos-listado-documento/listado-item',
            template: '<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?> <a class="ui blue icon label" onclick="modalRegistroItem();"><i class="plus icon"></i> Nuevo Item</a>'+
                      '<a class="ui looping pulsating transition green icon label" onclick="ExcelKendoGrid('+ "'Item'" + ');"><i class="file excel icon"></i> Listado Excel</a> <?php } ?>',
            parameterMap: function(options){
                
                let params = JSON.stringify($.makeArray(options));
                
                options = {};
                
                return options;
            },
            fields: {
                id: 'dcu_item_id',
                fields: {
                }
            },
            columns: [
                {
                    title: "",
                    headerTemplate: '<div class="ui fluid grey top attached label" style="height: 100%;"></div>',
                    headerAttributes: { style: "text-align: center;"},
                    sticky: true, stickable: true,
                    columns: [
                        {
                            field: "", title: "", width: 200, attributes:{ style: "text-align: center;"}, headerAttributes: { style: "text-align: center;" },
                            headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Acciones</div>',
                            template: '<?php if ($tipoUsuario == constant('ID_USUARIO_CONTADOR')) { ?>'+
                                      '<a class="ui blue icon label" data-content="Editar" data-variation="tiny blue" data-position="left center" onclick="modalEditarItem(#= dcu_item_id #);"><i class="edit outline icon"></i></a>'+
                                      '<?php } ?>'+
                                      '<a class="ui green icon label" data-content="Ver" data-variation="tiny green" data-position="left center" onclick="modalVerItem(#= dcu_item_id #);"><i class="eye icon"></i></a>',
                            hidden: false, sortable: false, filterable: false
                        }
                    ]
                },
                {
                    title: "Listado Items",
                    headerTemplate: '<div class="ui fluid blue top attached label" style="height: 100%;">Listado Items</div>',
                    headerAttributes: { style: "background: white; text-align: center; color: blue;"},
                    columns: [
                        {
                            field: "dcu_item_descripcion", title: 'Descripción', width: 300, attributes:{ style: "text-align: center;" },
                            headerAttributes: { style: " text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Descripción</div>',
                            hidden: false, sortable: false, filterable: true
                        },
                        { 
                            field: "", title: 'Considerar Excel',width: 150, attributes:{ style: " text-align: center;" },
                            headerAttributes: { style: "text-align: center;" }, headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Considerar Excel</div>',
                            template: '<div class="ui teal fitted toggle checkbox" onchange="CambiarEstadoItem($(this),#= dcu_item_id #);"><input type="checkbox" # if (dcu_item_estado == "Activo") { # checked # } # ><label></label></div>',
                            hidden: false, sortable: false, filterable: false
                        }
                    ]
                    
                }
            ],
            dataBound: function (e) {
                UpdateMDL();

                $('.label.icon').popup();
                
            }
            
        });
		
		// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
		$("#Session_Modulo").text('<?= $SessionModulo ?>');
		
		$('.VD_btnVerArchivo').click(function(e) {
			var _idArchivo = $(this).data('idarchivo');

			MainDialog({
				tipo: 'prompt',
				titulo: 'Ver archivo',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/documentos/wsg/procesos-ver-documento/contenido-ver-archivo/',
					datos: {
						idArchivo: _idArchivo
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

		$('.VD_btnVerFondo').click(function(e) {
			var _idFondoDetalle = $(this).data('idfondodetalle');
			var _idFondo = $(this).data('idfondo');

			MainDialog({
				tipo: 'prompt',
				titulo: 'Ver fondo',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/documentos/wsg/procesos-ver-documento/contenido-ver-fondo/',
					datos: {
						idFondo: _idFondo,
						idFondoDetalle: _idFondoDetalle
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

		$('#VD_btnPrevious').click(function(e) {
			e.preventDefault();
			verDocumentoAnteriorSiguienteListadoAntiguo($(this).attr('data-direccion'));
		});

		$('#VD_btnNext').click(function(e) {
			e.preventDefault();
			verDocumentoAnteriorSiguienteListadoAntiguo($(this).attr('data-direccion'));
		});

		function verDocumentoAnteriorSiguienteListadoAntiguo(direccion) {
			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-ver-documento/ver-documento-anterior-siguiente-listado-antiguo',
				data: {
					idDocumentoActual: _idDocumento,
					clasificacionDocumento: <?= $rsDcnDocumento['dcu_cdo_id'] ?>,
					direccion: direccion,
				}
			}).done(function(jsn) {
				if (jsn.status == 2) {
					if (jsn.data == 0) {
						alert('Último documento de la lista');
					} else {
						location.href = '/#documentos/ver-documento/' + jsn.data;
					}
				} else if (jsn.status == 1) {
					alert(jsn.error);
				}
			});
		}

		<?php if ($rsDcnDocumento['dcu_version'] == 2) { ?>
		$('#VD_btnPreviousNuevo').click(function(e) {
			e.preventDefault();
			verDocumentoAnteriorSiguienteListadoNuevo($(this).attr('data-direccion'));
		});

		$('#VD_btnNextNuevo').click(function(e) {
			e.preventDefault();
			verDocumentoAnteriorSiguienteListadoNuevo($(this).attr('data-direccion'));
		});

		function verDocumentoAnteriorSiguienteListadoNuevo(direccion) {
			$.ajax({
				method: 'POST',
				url: '/documentos/wsg/procesos-ver-documento/ver-documento-anterior-siguiente-listado-nuevo',
				data: {
					idDocumentoActual: _idDocumento,
					idOrdenPagoActual: <?= $rsOrdenPago['op_id'] ?>,
					clasificacionDocumento: <?= $rsDcnDocumento['dcu_cdo_id'] ?>,
					direccion: direccion,
				}
			}).done(function(jsn) {
				if (jsn.status == 2) {
					if (jsn.data == 0) {
						alert('Último documento de la lista');
					} else {
						location.href = '/#documentos/ver-documento/' + jsn.data;
					}
				} else if (jsn.status == 1) {
					alert(jsn.error);
				}
			});
		}
		<?php } ?>

		$('#VD_btnVolver').click(function(e) {
			e.preventDefault();
			location.href = '/#documentos/listado-documentos';
		});

		$('#VD_btnVolverNuevo').click(function(e) {
			e.preventDefault();
			location.href = '/#documentos/listado-documentos-nuevos';
		});

		$('#VD_btnVerDocMat').click(function(e) {
			e.preventDefault();
			location.href = "/#documentos/ver-orden/<?= $rsDcnDocumento['dcu_id'] ?>";
		});

		$('#VD_btnVistaPrevia').click(function(e) {
			MainDialog({
				tipo: 'prompt',
				titulo: 'Vista previa del documento',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-guardado/',
					datos: {
						nombreArchivoXml: _NombreArchivo,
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

		$('#VD_btnNuevo').click(function(e) {
			MainDialog({
				tipo: 'prompt',
				titulo: 'Nueva ventana',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/documentos/wsg/procesos-registro-documento/vista-previa-documento-nuevo/',
					datos: {
						nombreArchivoXml: _NombreArchivo,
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

		$('#VD_btnDescargarXml').click(function(e) {
			e.preventDefault();

			$.fileDownload('/documentos/wsg/procesos-listado-documento/get-documento-xml', {
				data: {
					idDocumento: _idDocumento
				},
				httpMethod: "POST"
			});
		});

		$('#VD_btnDescargarConstancia').click(function(e) {
			e.preventDefault();

			$.fileDownload('/programacion/wsg/procesos-listado-ordenes-pago/get-constancia-pago', {
				data: {
					idDocumento: _idDocumento
				},
				httpMethod: "POST"
			});
		});

		$('#VD_btnDescargarConstanciaNuevo').click(function(e) {
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			e.preventDefault();

			$.fileDownload('/programacion/wsg/procesos-listado-ordenes-pago/get-constancia-pago', {
				data: {
					idOrden: _idOrden
				},
				httpMethod: "POST"
			});
		});

		$('#VD_btnEditarDocumento').click(function(e) {
			e.preventDefault();
			location.href = '/#documentos/modificar-documento/' + _idDocumento;
		});

		$('#VD_btnIngresarDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/ingresar-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA_MOVILIDAD')) { ?>
			
				$("#modal_proceso").text('Ingresar Documento');
			
				$('.ui.basic.modal').modal({
					closable  : false,
					onApprove : function() {
						$.ajax({
							method: 'POST',
							url: _urlPost,
							data: _dataPost
						}).done(function(jsn) {
							location.reload();
						});
						
						$.toast({
							class: 'success',
							message: 'Proceso Completo'
						});
					},
					onDeny    : function(){
						$.toast({
							class: 'error',
							message: 'Proceso Cancelado'
						});
					},
				}).modal('show');
			
			<?php } else { ?>

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por ingresar el documento. ¿Desea continuar? aaa',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function() {
								$.ajax({
									method: 'POST',
									url: _urlPost,
									data: _dataPost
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
			
			<?php } ?>
			
		});

		$('#VD_btnAprobarDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/aprobar-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA_MOVILIDAD')) { ?>
			
				$("#modal_proceso").text('Aprobar Documento');
			
				$('.ui.basic.modal').modal({
					closable  : false,
					onApprove : function() {
						$.ajax({
							method: 'POST',
							url: _urlPost,
							data: _dataPost
						}).done(function(jsn) {
							location.reload();
						});
						
						$.toast({
							class: 'success',
							message: 'Proceso Completo'
						});
					},
					onDeny    : function(){
						$.toast({
							class: 'error',
							message: 'Proceso Cancelado'
						});
					},
				}).modal('show');
			
			<?php } else { ?>
			
			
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
									url: _urlPost,
									data: _dataPost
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
				
			<?php } ?>
		});

		$('#VD_btnDesaprobarDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			MainDialog({
				tipo: 'prompt',
				titulo: 'Desaprobar documento',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: _urlPost,
					datos: _dataPost,
					frmAjx: {
						idFrm: '#LD_frmDesaprobarDocumento',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.LD_motivo !== undefined && data.error.LD_motivo !=
									'') {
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar'
					}
				}
			});
		});

		$('#VD_btnAprobarAdmDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/aprobar-adm-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			<?php if ($rsDcnDocumento['dcu_tdo_id'] == constant('ID_TIPO_DOC_PLANILLA_MOVILIDAD')) { ?>
			
				$("#modal_proceso").text('Aprobar Adm Documento');
			
				$('.ui.basic.modal').modal({
					closable  : false,
					onApprove : function() {
						$.ajax({
							method: 'POST',
							url: _urlPost,
							data: _dataPost
						}).done(function(jsn) {
							location.reload();
						});
						
						$.toast({
							class: 'success',
							message: 'Proceso Completo'
						});
					},
					onDeny    : function(){
						$.toast({
							class: 'error',
							message: 'Proceso Cancelado'
						});
					},
				}).modal('show');
			
			<?php } else { ?>

				MainDialog({
					tipo: 'confirm',
					titulo: 'Precaución!',
					contenido: 'Esta por aprobar(adm) el documento. ¿Desea continuar?',
					idDialog: '#BP_DialogConfirm',
					botones: {
						aceptar: {
							idAceptar: '#BP_btnDialogConfirmar',
							visible: true,
							click: function() {
								$.ajax({
									method: 'POST',
									url: _urlPost,
									data: _dataPost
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
			<?php } ?>
		});

		$('#VD_btnDesaprobarAdmDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-adm-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			MainDialog({
				tipo: 'prompt',
				titulo: 'Desaprobar(adm) documento',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: _urlPost,
					datos: _dataPost,
					frmAjx: {
						idFrm: '#LD_frmDesaprobarAdmDocumento',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.LD_motivo !== undefined && data.error.LD_motivo !=
									'') {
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar'
					}
				}
			});
		});

		$('#VD_btnDatosAdicionalesDocumento').click(function(e) {
			e.preventDefault();
			location.href = '/#documentos/datos-adicionales-documento/' + _idDocumento;
		});

		$('#VD_btnVerificarDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/verificar-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por verificar el documento. Recuerde realizar los cálculos contables. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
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

		$('#VD_btnAnularDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-anular-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			MainDialog({
				tipo: 'prompt',
				titulo: 'Anular documento',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: _urlPost,
					datos: _dataPost,
					frmAjx: {
						idFrm: '#LD_frmAnularDocumento',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.LD_motivo !== undefined && data.error.LD_motivo !=
									'') {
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar'
					}
				}
			});
		});

		$('#VD_btnProgramarDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/programar-documento';
			var _dataPost = {
				idDocumento: _idDocumento,
				token: _token
			};

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por programar el documento. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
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

		$('#VD_btnCancelarDocumento').click(function(e) {
			e.preventDefault();

			var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-cancelar-documento';
			var _dataPost = {
				idDocumento: _idDocumento
			};

			MainDialog({
				tipo: 'prompt',
				titulo: 'Cancelar documento',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: _urlPost,
					datos: _dataPost,
					frmAjx: {
						idFrm: '#LD_frmCancelarDocumento',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.LD_motivo !== undefined && data.error.LD_motivo !=
									'') {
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar'
					}
				}
			});
		});

		$('#VD_btnAdjuntarNotas').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Buscar notas crédito / débito',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-listado-documento/contenido-buscar-notas/',
					datos: {
						idDocumento: _idDocumento,
						ruc: _ruc
					},
					success: function() {
						UpdateMDL();

						$('.LD_btnVerDocumento').click(function(e) {
							e.preventDefault();

							var _idDocumento = $(this).data('idnota');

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

						$('.LD_btnAsignarNota').click(function(e) {
							e.preventDefault();

							var _idNota = $(this).data('idnota');
							var _idDocumento = $(this).data('iddocumento');

							MainDialog({
								tipo: 'prompt',
								titulo: 'Aplicar nota crédito / débito',
								tipoContenido: 'ajax',
								idDialog: '#BP_DialogPromptSmall',
								contenido: {
									url: '/documentos/wsg/procesos-listado-documento/contenido-aplicar-nota',
									datos: {
										idDocumento: _idDocumento,
										idNota: _idNota
									},
									frmAjx: {
										idFrm: '#AN_frmAplicarNota',
										success: function(data) {
											if (data.status == 1) {
												if (data.error !== undefined &&
													data.error != '') {
													alert(data.error);
												}
											} else if (data.status == 2) {
												location.reload();
												AJS.dialog2(
													"#BP_DialogPromptMedium"
												).hide();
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
										idCancelar: '#BP_btnDialogPromptSmallCancelar',
										texto: 'Cerrar'
									}
								}
							});
						});

						$('.LD_btnQuitarNota').click(function(e) {
							e.preventDefault();

							var _idNota = $(this).data('idnota');
							var _idDocumento = $(this).data('iddocumento');

							MainDialog({
								tipo: 'prompt',
								titulo: 'Quitar nota crédito / débito',
								tipoContenido: 'ajax',
								idDialog: '#BP_DialogPromptSmall',
								contenido: {
									url: '/documentos/wsg/procesos-listado-documento/contenido-quitar-nota',
									datos: {
										idDocumento: _idDocumento,
										idNota: _idNota
									},
									frmAjx: {
										idFrm: '#QN_frmQuitarNota',
										success: function(data) {
											if (data.status == 1) {
												if (data.error !== undefined &&
													data.error != '') {
													alert(data.error);
												}
											} else if (data.status == 2) {
												location.reload();
												AJS.dialog2(
													"#BP_DialogPromptMedium"
												).hide();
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
										idCancelar: '#BP_btnDialogPromptSmallCancelar',
										texto: 'Cerrar'
									}
								}
							});
						});
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: false
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});

		$('#VD_btnFraccionarDocumento').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Detalle de fraccionamiento',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptXlarge',
				contenido: {
					url: '/documentos/wsg/procesos-listado-documento/contenido-fraccionar-documento/',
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
						visible: false,
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptXlargeCancelar'
					}
				}
			});
		});

		$('#VD_btnCalculosContables').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Cálculos contables',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-listado-documento-cuota/contenido-calculos-contables',
					datos: {
						idDocumento: _idDocumento
					},
					frmAjx: {
						idFrm: '#LC_frmCalculosContables',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.DA_iptImporteDet !== undefined && data.error
									.DA_iptImporteDet != '') {
									SetErrMDL('#DA_iptImporteDet', false);
								}
								if (data.error.DA_iptPorcentajeDet !== undefined && data.error
									.DA_iptPorcentajeDet != '') {
									SetErrMDL('#DA_iptPorcentajeDet', false);
								}
								if (data.error.DA_iptMontoDet !== undefined && data.error
									.DA_iptMontoDet != '') {
									SetErrMDL('#DA_iptMontoDet', false);
								}
								if (data.error.DA_iptImporteTotalDet !== undefined && data.error
									.DA_iptImporteTotalDet != '') {
									SetErrMDL('#DA_iptImporteTotalDet', false);
								}
								<?php if ($rsTipoMoneda['tim_id'] != constant('ID_TIPO_MONEDA_POR_DEFECTO')) { ?>
								if (data.error.DA_iptValorCambioDet !== undefined && data.error
									.DA_iptValorCambioDet != '') {
									SetErrMDL('#DA_iptValorCambioDet', false);
								}
								if (data.error.DA_iptMontoCambioDet !== undefined && data.error
									.DA_iptMontoCambioDet != '') {
									SetErrMDL('#DA_iptMontoCambioDet', false);
								}
								if (data.error.DA_iptImporteCambioDet !== undefined && data.error
									.DA_iptImporteCambioDet != '') {
									SetErrMDL('#DA_iptImporteCambioDet', false);
								}
								<?php } ?>
								if (data.error.DA_iptNroPagoRet !== undefined && data.error
									.DA_iptNroPagoRet != '') {
									SetErrMDL('#DA_iptNroPagoRet', false);
								}
								if (data.error.DA_iptImportePagoRet !== undefined && data.error
									.DA_iptImportePagoRet != '') {
									SetErrMDL('#DA_iptImportePagoRet', false);
								}
								if (data.error.DA_iptPorcentajeRet !== undefined && data.error
									.DA_iptPorcentajeRet != '') {
									SetErrMDL('#DA_iptPorcentajeRet', false);
								}
								if (data.error.DA_iptImporteRet !== undefined && data.error
									.DA_iptImporteRet != '') {
									SetErrMDL('#DA_iptImporteRet', false);
								}
								if (data.error.DA_iptPorcentajePer !== undefined && data.error
									.DA_iptPorcentajePer != '') {
									SetErrMDL('#DA_iptPorcentajePer', false);
								}
								if (data.error.DA_iptImportePer !== undefined && data.error
									.DA_iptImportePer != '') {
									SetErrMDL('#DA_iptImportePer', false);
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

		$('#VD_btnLibroCompras').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Libro compras',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: '/documentos/wsg/procesos-ver-documento/contenido-libro-compras',
					datos: {
						idDocumento: _idDocumento
					},
					frmAjx: {
						idFrm: '#LD_frmLibroCompras',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.VD_iptCodigoLibro !== undefined && data.error
									.VD_iptCodigoLibro != '') {
									SetErrMDL('#VD_iptCodigoLibro', false);
								}
								if (data.error.VD_iptCorrelativoLibro !== undefined && data.error
									.VD_iptCorrelativoLibro != '') {
									SetErrMDL('#VD_iptCorrelativoLibro', false);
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar'
					}
				}
			});
		});

		$('#DA_btnBuscarCuenta').click(function(e) {
			e.preventDefault();
			MainDialog({
				tipo: 'prompt',
				titulo: 'Buscar cuenta bancaria',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-cuenta-bancaria/',
					datos: {
						ruc: _ruc,
						idDocumento: _idDocumento
					},
					success: function() {
						UpdateMDL();

						$('.AD_btnAdicionarCuenta').click(function(e) {
							e.preventDefault();

							var _idCuenta = $(this).data('id');
							var _tipoCuenta = $('input[name="AD_iptTipoCuenta' +
								_idCuenta + '"]:checked').val();

							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento',
								data: {
									idDocumento: _idDocumento,
									idCuenta: _idCuenta,
									tipoCuenta: _tipoCuenta
								}
							}).done(function(data) {
								if (data.status == 1) {
									alert('Ya esta asignado la cuenta');
								} else if (data.status == 2) {
									$('#DA_contentListaCuentasBancarias').load(
										'/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas', {
											idDocumento: _idDocumento
										});
									AJS.dialog2("#BP_DialogPromptMedium").hide();
								}
							});
						});
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: false
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});

		var _tipoMoneda = "<?= $rsDcnDocumento['dcu_tim_id'] ?>";

		$('#DA_btnBuscarOtrasCuentas').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Buscar cuentas sin RUC',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-otras-cuentas-bancarias/',
					datos: {
						tipoMoneda: _tipoMoneda
					},
					success: function() {
						UpdateMDL();

						$('.AD_btnAdicionarOtraCuenta').click(function(e) {
							e.preventDefault();

							var _idCuenta = $(this).data('id');
							var _tipoCuenta = $('input[name="AD_iptTipoCuenta' +
								_idCuenta + '"]:checked').val();

							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento',
								data: {
									idDocumento: _idDocumento,
									idCuenta: _idCuenta,
									tipoCuenta: _tipoCuenta
								}
							}).done(function(data) {
								if (data.status == 1) {
									alert('Ya esta asignado la cuenta');
								} else if (data.status == 2) {
									$('#DA_contentListaCuentasBancarias').load(
										'/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas', {
											idDocumento: _idDocumento
										});
									AJS.dialog2("#BP_DialogPromptMedium").hide();
								}
							});
						});
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: false
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});

		$('#DA_btnAgregarCuenta').click(function(e) {
			e.preventDefault();

			MainDialog({
				tipo: 'prompt',
				titulo: 'Agregar cuenta bancaria',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-agregar-cuenta-bancaria/',
					datos: {
						ruc: _ruc,
						idDocumento: _idDocumento
					},
					frmAjx: {
						idFrm: '#DA_frmAgregarCuentaBancaria',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.DA_iptEntidadFinanciera !== undefined && data.error
									.DA_iptEntidadFinanciera != '') {
									SetErrMDL('#DA_iptEntidadFinanciera', false);
								}
								if (data.error.DA_iptTipoCuenta !== undefined && data.error
									.DA_iptTipoCuenta != '') {
									SetErrMDL('#DA_iptTipoCuenta', false);
								}
								if (data.error.DA_iptTipoMonenda !== undefined && data.error
									.DA_iptTipoMonenda != '') {
									SetErrMDL('#DA_iptTipoMonenda', false);
								}
								if (data.error.DA_iptNroCuenta !== undefined && data.error
									.DA_iptNroCuenta != '') {
									SetErrMDL('#DA_iptNroCuenta', false);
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

		$(document).on('click', '.DA_btnQuitarCuenta', function(e) {
			e.preventDefault();

			var _idDocumentoCuenta = $(this).data('id');

			MainDialog({
				tipo: 'confirm',
				titulo: 'Advertencia!',
				contenido: 'Esta por eliminar una asignación de cuenta bancaria. ¿Desea continuar con la acción?.',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-datos-adicionales-documento/quitar-cuenta-bancaria',
								data: {
									idDocumentoCuenta: _idDocumentoCuenta
								}
							}).done(function(jsn) {
								$('#DA_contentListaCuentasBancarias').load(
									'/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas', {
										idDocumento: _idDocumento
									});
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar'
					}
				}
			});
		});

		$(document).on('click', '.DA_btnEditarCuenta', function(e) {
			e.preventDefault();

			var _idDocumentoCuenta = $(this).data('id');

			MainDialog({
				tipo: 'prompt',
				titulo: 'Editar cuenta bancaria',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-editar-cuenta-bancaria/',
					datos: {
						ruc: _ruc,
						idDocumentoCuenta: _idDocumentoCuenta
					},
					frmAjx: {
						idFrm: '#DA_frmEditarCuentaBancaria',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.DA_iptEntidadFinanciera !== undefined && data.error
									.DA_iptEntidadFinanciera != '') {
									SetErrMDL('#DA_iptEntidadFinanciera', false);
								}
								if (data.error.DA_iptTipoCuenta !== undefined && data.error
									.DA_iptTipoCuenta != '') {
									SetErrMDL('#DA_iptTipoCuenta', false);
								}
								if (data.error.DA_iptTipoMonenda !== undefined && data.error
									.DA_iptTipoMonenda != '') {
									SetErrMDL('#DA_iptTipoMonenda', false);
								}
								if (data.error.DA_iptNroCuenta !== undefined && data.error
									.DA_iptNroCuenta != '') {
									SetErrMDL('#DA_iptNroCuenta', false);
								}
							} else if (data.status == 2) {
								$('#DA_contentListaCuentasBancarias').load(
									'/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas', {
										idDocumento: _idDocumento
									});
								AJS.dialog2("#BP_DialogPromptMedium").hide();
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

		$(document).on('click', '.DA_btnEliminarCuenta', function(e) {
			e.preventDefault();

			var _idDocumentoCuenta = $(this).data('id');

			MainDialog({
				tipo: 'confirm',
				titulo: 'Advertencia!',
				contenido: 'Esta por eliminar esta cuenta bancaria. ¿Desea continuar?.',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-datos-adicionales-documento/eliminar-cuenta-bancaria',
								data: {
									idDocumentoCuenta: _idDocumentoCuenta
								}
							}).done(function(jsn) {
								$('#DA_contentListaCuentasBancarias').load(
									'/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas', {
										idDocumento: _idDocumento
									});
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar'
					}
				}
			});
		});

		//botones especiales para las ordenes

		$('#DA_btnBuscarCuentaNuevo').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			MainDialog({
				tipo: 'prompt',
				titulo: 'Buscar cuenta bancaria',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-cuenta-bancaria/',
					datos: {
						ruc: _ruc,
						idDocumento: _idDocumento
					},
					success: function() {
						UpdateMDL();

						$('.AD_btnAdicionarCuenta').click(function(e) {
							e.preventDefault();

							var _idCuenta = $(this).data('id');
							var _tipoCuenta = $('input[name="AD_iptTipoCuenta' +
								_idCuenta + '"]:checked').val();

							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento-nuevo',
								data: {
									idDocumento: _idDocumento,
									idCuenta: _idCuenta,
									tipoCuenta: _tipoCuenta,
									idOrden: _idOrden
								}
							}).done(function(data) {
								if (data.status == 1) {
									alert('Ya esta asignado la cuenta');
								} else if (data.status == 2) {
									$('#DA_contentListaCuentasBancarias').load(
										'/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas', {
											idDocumento: _idDocumento
										});
									AJS.dialog2("#BP_DialogPromptMedium").hide();
								}
							});
						});
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: false
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});

		$('#DA_btnBuscarOtrasCuentasNuevo').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			MainDialog({
				tipo: 'prompt',
				titulo: 'Buscar cuentas sin RUC',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptMedium',
				contenido: {
					url: '/documentos/wsg/procesos-datos-adicionales-documento/contenido-buscar-otras-cuentas-bancarias/',
					datos: {
						tipoMoneda: _tipoMoneda
					},
					success: function() {
						UpdateMDL();

						$('.AD_btnAdicionarOtraCuenta').click(function(e) {
							e.preventDefault();

							var _idCuenta = $(this).data('id');
							var _tipoCuenta = $('input[name="AD_iptTipoCuenta' +
								_idCuenta + '"]:checked').val();

							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-datos-adicionales-documento/asignar-cuenta-documento-nuevo',
								data: {
									idDocumento: _idDocumento,
									idCuenta: _idCuenta,
									tipoCuenta: _tipoCuenta,
									idOrden: _idOrden
								}
							}).done(function(data) {
								if (data.status == 1) {
									alert('Ya esta asignado la cuenta');
								} else if (data.status == 2) {
									$('#DA_contentListaCuentasBancarias').load(
										'/documentos/wsg/procesos-datos-adicionales-documento/listado-cuenta-bancaria-asignadas', {
											idDocumento: _idDocumento
										});
									AJS.dialog2("#BP_DialogPromptMedium").hide();
								}
							});
						});
					}
				},
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogPromptMediumActualizar',
						visible: false
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptMediumCancelar'
					}
				}
			});
		});

		$('#VD_btnIngresarDocumentoNuevo').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/ingresar-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnIngresarDocumentoNuevo").attr('disabled',true);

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
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							$("#VD_btnIngresarDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		$('#VD_btnAprobarDocumentoNuevo').click(function(e) {
			e.preventDefault();

			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/aprobar-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnAprobarDocumentoNuevo").attr('disabled',true);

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
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							$("#VD_btnAprobarDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		$('#VD_btnDesaprobarDocumentoNuevo').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-desaprobar-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnDesaprobarDocumentoNuevo").attr('disabled', true);

			MainDialog({
				tipo: 'prompt',
				titulo: 'Desaprobar documento - orden',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: _urlPost,
					datos: _dataPost,
					frmAjx: {
						idFrm: '#LD_frmDesaprobarDocumentoNuevo',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.LD_motivo !== undefined && data.error.LD_motivo !=
									'') {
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar',
						click: function(){
							$("#VD_btnDesaprobarDocumentoNuevo").attr('disabled', false);
						}
					}
				}
			});

		});

		$('#VD_btnAprobarAdmDocumentoNuevo').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/aprobar-adm-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnAprobarAdmDocumentoNuevo").attr('disabled',true);
			
			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por aprobar(adm) el documento. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							$("#VD_btnAprobarAdmDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		$('#VD_btnDesaprobarAdmDocumentoNuevo').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost =
				'/documentos/wsg/procesos-listado-documento/contenido-desaprobar-adm-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnDesaprobarAdmDocumentoNuevo").attr('disabled',true);

			MainDialog({
				tipo: 'prompt',
				titulo: 'Desaprobar(adm) documento - orden',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: _urlPost,
					datos: _dataPost,
					frmAjx: {
						idFrm: '#LD_frmDesaprobarAdmDocumentoNuevo',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.LD_motivo !== undefined && data.error.LD_motivo !=
									'') {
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar',
						click: function(){
							$("#VD_btnDesaprobarAdmDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		$('#VD_btnVerificarDocumentoNuevo').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/verificar-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnVerificarDocumentoNuevo").attr('disabled',true);

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por verificar el documento. Recuerde realizar los cálculos contables. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							$("#VD_btnVerificarDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		$('#VD_btnAnularDocumentoNuevo').click(function(e) {
			e.preventDefault();

			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/anular-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnAnularDocumentoNuevo").attr('disabled',true);

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por anular el documento. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							$("#VD_btnAnularDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		$('#VD_btnCancelarDocumentoNuevo').click(function(e) {
			e.preventDefault();

			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/contenido-cancelar-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			$("#VD_btnCancelarDocumentoNuevo").attr('disabled',true);

			MainDialog({
				tipo: 'prompt',
				titulo: 'Cancelar documento - orden',
				tipoContenido: 'ajax',
				idDialog: '#BP_DialogPromptSmall',
				contenido: {
					url: _urlPost,
					datos: _dataPost,
					frmAjx: {
						idFrm: '#LD_frmCancelarDocumentoNuevo',
						success: function(data) {
							if (data.status == 1) {
								if (data.error.LD_motivo !== undefined && data.error.LD_motivo !=
									'') {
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
						idAceptar: '#BP_btnDialogPromptSmallActualizar',
						visible: true
					},
					cancelar: {
						idCancelar: '#BP_btnDialogPromptSmallCancelar',
						click: function(){
							$("#VD_btnCancelarDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		$('#VD_btnProgramarDocumentoNuevo').click(function(e) {
			e.preventDefault();

			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-listado-documento/programar-documento-nuevo';
			var _dataPost = {
				idDocumento: _idOrden,
				token: _token
			};
			
			$("#VD_btnProgramarDocumentoNuevo").attr('disabled',true);

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por programar el documento. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							$("#VD_btnProgramarDocumentoNuevo").attr('disabled',false);
						}
					}
				}
			});
		});

		//Fin de botones

		$('#VD_btnFormatearDocumento').click(function(e) {
			e.preventDefault();
			
			$("#VD_btnFormatearDocumento").attr('disabled',true);

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por formatear el documento. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: '/documentos/wsg/procesos-listado-documento/formatear-documento',
								data: {
									idDocumento: _idDocumento
								}
							}).done(function(jsn) {
								location.reload()
								//dataSourceListadoDocumentoOrdenes.read();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							$("#VD_btnFormatearDocumento").attr('disabled',false);
						}
					}
				}
			});
		});
		
			$('#VD_btnLevantarBloqueoDocumento').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-modificar-documento/levantar-bloqueo-documento';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			//$("#VD_btnLevantarBloqueoDocumento").attr('disabled',true);

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por levantar el bloquo del documento. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							//$("#VD_btnLevantarBloqueoDocumento").attr('disabled',false);
						}
					}
				}
			});
		});
		
		
		$('#VD_btnAgregarBloqueoDocumento').click(function(e) {
			e.preventDefault();
			var _idOrden = "<?= $rsOrdenPago['op_id'] ?>";
			var _urlPost = '/documentos/wsg/procesos-modificar-documento/agregar-bloqueo-documento';
			var _dataPost = {
				idDocumento: _idOrden
			};
			
			//$("#VD_btnAgregarBloqueoDocumento").attr('disabled',true);

			MainDialog({
				tipo: 'confirm',
				titulo: 'Precaución!',
				contenido: 'Esta por agregar el bloqueo al documento. ¿Desea continuar?',
				idDialog: '#BP_DialogConfirm',
				botones: {
					aceptar: {
						idAceptar: '#BP_btnDialogConfirmar',
						visible: true,
						click: function() {
							$.ajax({
								method: 'POST',
								url: _urlPost,
								data: _dataPost
							}).done(function(jsn) {
								location.reload();
							});
						}
					},
					cancelar: {
						idCancelar: '#BP_btnDialogCancelar',
						click: function(){
							//$("#VD_btnAgregarBloqueoDocumento").attr('disabled',false);
						}
					}
				}
			});
		});
		
		$('#VR_btnImprimirPlanillaMovilidad').click(function(e) {
            e.preventDefault();

            var _idDocumento = "<?= $rsDcnDocumento['dcu_id'] ?>";

            $.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-ver-documento/generar-pdf-planilla-movilidad',
                data: {idDocumento: _idDocumento}
            }).done(function(jsn) {
               if (jsn.status == 1) {
                    console.log('fallo!!');
                } else if (jsn.status == 2) {
                    _linkDescargaPdf = jsn.link_pdf;

                    //newWindow = window.open(_linkDescargaPdf, '_blank');
                    open(_linkDescargaPdf,'_parent');

                    /*if (newWindow == null || typeof(newWindow) == 'undefined') {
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
                    }*/
                }
            });
        });
	}





/* -------- */

function modalFuncionalidadActualizarInformacion(){

	FormValidation({ form: $('#modalActualizarInformacionDocumento #formActualizarInformacionDocumento'), url: '/documentos/wsg/procesos-documento-starsoft/registro-datos', table: 'Documento', modal: $("#modalActualizarInformacionDocumento"),
					rules: { type: { identifier  : 'dcu_type', rules: [ { type   : 'empty' } ] },  destino: { identifier  : 'dcu_destino', rules: [ { type   : 'empty' } ] }, cuentaContable: { identifier  : 'dcu_cuenta_contable', rules: [ { type   : 'empty' } ] } }, closeModal: true, clear: true });

	kendoDropDownList({ input: $("#modalActualizarInformacionDocumento #TipoDocumento"), text: 'texto', value: 'value', dataSource: [{texto: 'Bienes', value: 1}, {texto: 'Servicio', value: 2 }], option: "-Seleccione-", label: "Tipo Documento"});
	kendoDropDownList({ input: $("#modalActualizarInformacionDocumento #DestinoOperacion"), text: 'texto', value: 'value', dataSource:[{texto: 'OP. GRAV. DEST. GRAV.', value: '001'},{texto: 'OP. GRAV. DEST. MIXTO', value: '002'},{texto: 'OP. GRAV. DEST. NO GRA', value: '003'}, {texto: 'OPER. NO GRAVADAS', value: '004'}, {texto: 'IMPORTACIÓN', value: '005'}] , option: "-Seleccione-", label: "Destino Operación" });

	kendoDropDownList({ input: $("#modalActualizarInformacionDocumento #CuentaContable"), text: 'doc_cunt_cnt_descripcion', value: 'doc_cunt_cnt_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'DocumentoCuentaContable' , option: "-Seleccione-", label: "Cuenta Contable" });

}

function modalActualizarInformacionDocumento(id){
	
	// let loading = $('#ContenedorPrincipalVentas').dimmer({
	// 	closable: true,
	// 	displayLoader: true,
	// 	loaderVariation: 'slow blue medium elastic',
	// 	loaderText: 'Cargando...'
	// }).dimmer('show');
	
	$.ajax({
		method: 'post',
		url: '/documentos/wsg/procesos-documento-starsoft/seleccionar-datos-starsoft',
		data: { id: id, table: 'Documento'}
	}).done(function(jsn){
		
		$.toast({
			class: (jsn.status == 1) ? 'error' : 'success',
			message: (jsn.status == 1) ? jsn.error : jsn.success,
			displayTime: 5000,
			showProgress: 'bottom',
			classProgress: 'black'
		});
		
		if(jsn.status == 1){
			
		}
		
		if(jsn.status == 2){
			
			$("#modalActualizarInformacionDocumento").modal({
				autofocus: false,
				closable: false,
				onShow: function(){

					modalFuncionalidadActualizarInformacion();

					$("#modalActualizarInformacionDocumento input[name='dcu_id']").val(_idDocumento);

					if(jsn.datosDocumento['dcu_type']){

						let type =  $('#modalActualizarInformacionDocumento #formActualizarInformacionDocumento select[name="dcu_type"]').data("kendoDropDownList");

						type.value(jsn.datosDocumento['dcu_type']);

					}

					if(jsn.datosDocumento['dcu_destino']){

						let destino = $('#modalActualizarInformacionDocumento #formActualizarInformacionDocumento select[name="dcu_destino"]').data("kendoDropDownList");

						destino.value(jsn.datosDocumento['dcu_destino']);

					}
					

					if(jsn.datosDocumento['dcu_cuenta_contable']){

						let cuentaContable = $('#modalActualizarInformacionDocumento #formActualizarInformacionDocumento select[name="dcu_cuenta_contable"]').data("kendoDropDownList");

						if(!cuentaContable.dataSource.data().some(item => item.value === jsn.datosDocumento['dcu_cuenta_contable'])){

							cuentaContable.dataSource.add({ doc_cunt_cnt_descripcion: jsn.datosDocumento['doc_cunt_cnt_descripcion'], doc_cunt_cnt_id: jsn.datosDocumento['doc_cunt_cnt_id']});
							cuentaContable.value(jsn.datosDocumento['doc_cunt_cnt_id']);

						}  

					}

				},
				onHidden: function(){
					
					$(this).find('#formActualizarInformacionDocumento').form('clear');

					$("#modalActualizarInformacionDocumento #menuRegistro .item").tab('cache remove', 'ActualizarInformacion');

					let type =  $('#modalActualizarInformacionDocumento #formActualizarInformacionDocumento select[name="dcu_type"]').data("kendoDropDownList");
					type.value(-1);

					let destino = $('#modalActualizarInformacionDocumento #formActualizarInformacionDocumento select[name="dcu_destino"]').data("kendoDropDownList");

					destino.value(-1);

					let cuentaContable = $('#modalActualizarInformacionDocumento #formActualizarInformacionDocumento select[name="dcu_cuenta_contable"]').data("kendoDropDownList");

					cuentaContable.value(-1);
					
				},
				onApprove: function(e){
					
					$(this).find('#formActualizarInformacionDocumento').submit();
					return false;
				}
			}).modal('show');
			
		}
		
		//loading.dimmer('hide');
		
	});
	
}

function modalFuncionalidadItem(){

	kendoDropDownList({ input: $("#modalRegistroItem #CuentaDocumento"), text: 'cnt_descripcion', value: 'cnt_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'Cuenta' , option: "-Seleccione-", label: "Cuenta Documento" });
	kendoDropDownList({ input: $("#modalRegistroItem #CentroCostos"), text: 'ecc_descripcion', value: 'ecc_id', url: '/documentos/wsg/procesos-documento-starsoft/listado-datos', table: 'CentroCosto', option: "-Seleccione-", label: "Centro Costos" });

	FormValidation({ form: $('#modalRegistroItem #formActualizarItem'), url: '/documentos/wsg/procesos-listado-documento/registro-item', modal: $("#modalRegistroItem"), grid: $("#ListadoItem"), 
	clear: true, rules: { cuenta: { identifier  : 'dcu_item__cnt_id', rules: [ { type   : 'empty' } ] }, centroCosto: { identifier  : 'dcu_item__ecc_id', rules: [ { type   : 'empty' } ] } } });

}

 function modalRegistroItem(){
		
	$("#modalRegistroItem").dimmer('show');
	
	$("#modalRegistroItem").modal({
		autofocus: false,
		closable: false,
		onShow: function(){
			
			modalFuncionalidadItem();

		},
		onVisible: function(){
			
			$("#modalRegistroItem").dimmer('hide');
			
		},
		onApprove: function(){

			return false;

		}
		
	}).modal('show');
	
}

function modalEditarItem(id){

	let loading = $('#ContenedorPrincipalVentas').dimmer({
		closable: true,
		displayLoader: true,
		loaderVariation: 'slow blue medium elastic',
		loaderText: 'Cargando...'
	}).dimmer('show');

	$.ajax({
		method: 'post',
		url: '/documentos/wsg/procesos-listado-documento/seleccionar-item',
		data: { id: id }
	}).done(function(jsn){
		
		$.toast({
			class: (jsn.status == 1) ? 'error' : 'success',
			message: (jsn.status == 1) ? jsn.error : jsn.success,
			displayTime: 5000,
			showProgress: 'bottom',
			classProgress: 'black'
		});
		
		if(jsn.status == 1){
			
		}
		
		if(jsn.status == 2){
			
			$("#modalRegistroItem").modal({
				autofocus: false,
				closable: false,
				onShow: function(){

					$("#modalRegistroItem").dimmer('show');

					modalFuncionalidadItem();

					$(this).find('#formActualizarItem').form('clear');

					let formActualizarItems = $(this).find('#formActualizarItem').serializeArray(); // obtiene todos inputs y values que tengan asignado un name

					$.each(formActualizarItems, function(index, element){
		
						$('#modalRegistroItem #formActualizarItem').form('set value', element.name, jsn.datos[element.name]);

					});

					if(jsn.datos['dcu_item__cnt_id']){

						let Cuenta = $('#modalRegistroItem #formActualizarItem select[name="dcu_item__cnt_id"]').data("kendoDropDownList");

						if(!Cuenta.dataSource.data().some(item => item.value === jsn.datos['dcu_item__cnt_id'])){

							Cuenta.dataSource.add({ cnt_descripcion: jsn.datos['cnt_descripcion'], cnt_id: jsn.datos['cnt_id']});
							Cuenta.value(jsn.datos['cnt_id']);

						}  

					}

					if(jsn.datos['dcu_item__ecc_id']){

						let centroCosto = $('#modalRegistroItem #formActualizarItem select[name="dcu_item__ecc_id"]').data("kendoDropDownList");

						if(!centroCosto.dataSource.data().some(item => item.value === jsn.datos['dcu_item__ecc_id'])){

							centroCosto.dataSource.add({ ecc_descripcion: jsn.datos['ecc_descripcion'], ecc_id: jsn.datos['ecc_id']});
							centroCosto.value(jsn.datos['ecc_id']);

						}  

					}

				},
				onVisible: function(){

					$("#modalRegistroItem").dimmer('hide');
				},
				onHide: function(){
					
					$("#modalRegistroItem").dimmer('show');

				},
				onHidden: function(){

					modalLimpiarItem();

				},
				onApprove: function(e){
					
					return false;
				}
			}).modal('show');
			
		}
		
		loading.dimmer('hide');
		
	});

}

function modalLimpiarItem(){

	$("#modalRegistroItem").dimmer('hide');

	//----- form principal del contrato ----//
	
	$('#modalRegistroItem #formActualizarItem').form('clear');
	$('#modalRegistroItem #formActualizarItem').form('set as clean');

	$('#modalRegistroItem #formActualizarItem input[name="dcu_item__dcu_id"]').val(_idDocumento);

	$("#modalRegistroItem #formActualizarItem #CuentaDocumento").data('kendoDropDownList').destroy();
	$("#modalRegistroItem #formActualizarItem #CuentaDocumento").closest('.field').find('label').remove();

	$("#modalRegistroItem #formActualizarItem #CentroCostos").data('kendoDropDownList').destroy();
	$("#modalRegistroItem #formActualizarItem #CentroCostos").closest('.field').find('label').remove();

}

function modalVerItem(id){

	let loading = $('#ContenedorPrincipalVentas').dimmer({
		closable: true,
		displayLoader: true,
		loaderVariation: 'slow blue medium elastic',
		loaderText: 'Cargando...'
	}).dimmer('show');

	$.ajax({
		method: 'post',
		url: '/documentos/wsg/procesos-listado-documento/seleccionar-item',
		data: { id: id }
	}).done(function(jsn){
		
		$.toast({
			class: (jsn.status == 1) ? 'error' : 'success',
			message: (jsn.status == 1) ? jsn.error : jsn.success,
			displayTime: 5000,
			showProgress: 'bottom',
			classProgress: 'black'
		});
		
		if(jsn.status == 1){
			
		}
		
		if(jsn.status == 2){
			
			$("#modalVerItem").modal({
				autofocus: false,
				closable: false,
				onShow: function(){

					$("#modalVerItem").dimmer('show');

					$("#modalVerItem #itemHeader").text(jsn.datos.dcu_item_descripcion);
					$("#modalVerItem #itemUnidad").text('Unidad: ' + jsn.datos.dcu_item_unidad);
					$("#modalVerItem #ItemCantidad").text('Cantidad: ' + jsn.datos.dcu_item_cantidad);

					$("#modalVerItem #itemPrecioUnitario").html('<i class="dollar sign icon"></i> Precio Unitario: ' + jsn.datos.dcu_item_precio_unitario);
					$("#modalVerItem #itemValorUnitario").html('<i class="dollar sign icon"></i> Valor Unitario: ' + jsn.datos.dcu_item_valor_unitario);
					$("#modalVerItem #itemValorVenta").html('<i class="dollar sign icon"></i> Valor Venta: ' + jsn.datos.dcu_item_valor_venta);

					$("#modalVerItem #itemIgv").html('<i class="percent icon"></i> IGV: ' + jsn.datos.dcu_item_igv);
					$("#modalVerItem #itemTipoAfectacion").text('Tipo Afectación: ' + jsn.datos.dcu_item_tipo_afectacion);

				},
				onVisible: function(){

					$("#modalVerItem").dimmer('hide');
				},
				onHide: function(){
					
					$("#modalVerItem").dimmer('show');

				},
				onHidden: function(){

				},
				onApprove: function(e){
					
					return false;
				}
			}).modal('show');
			
		}
		
		loading.dimmer('hide');

	});
}

function CambiarEstadoItem(_checkbox, _id){
	
	_checkbox.checkbox('set disabled');
	
	$.ajax({
		method: 'POST',
		url: '/documentos/wsg/procesos-listado-documento/cambiar-estado',
		data: {id: _id , estado : _checkbox.find('input').prop('checked') }
		
	}).done(function(jsn){
		
		if(jsn.status == 1){
			
			$.toast({
				class: 'error',
				message: jsn.error,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			_checkbox.find('input').prop('checked', !_checkbox.find('input').prop('checked'));
			
		}
		
		if(jsn.status == 2){
			
			$.toast({
				class: 'success',
				message: jsn.success,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
		}
		
		_checkbox.checkbox('set enabled');
		
	});
	
}

function kendoDropDownList(objeto){
	
	if (objeto.input.data("kendoDropDownList")) {
		console.log('Ya existe el kendoDropDownList '+ objeto.input.attr('id'));
		return false;
	}
	
	objeto.input.kendoDropDownList({
		autoClose: false,
		enable: (objeto.enable) ? objeto.enable : true ,
		filter: "contains",
		fillMode: "flat",
		rounded: "large",
		autoBind: false,
		noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
		optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
		dataTextField: objeto.text,
		dataValueField: objeto.value,
		height: 300,
		value: 0,
		dataSource: 
		(objeto.dataSource) ? 
			objeto.dataSource 
		: 
		{ transport: 
			{ read: { 
				url: objeto.url, 
				dataType: "jsonp",
				type:'post'
				}, 
				parameterMap: function(options){
					
					let params = JSON.stringify($.makeArray(options));
					options = {};
					options.params = params;
					options.table = objeto.table;
					
					return options;
				} 
			}, 
			pageSize: 20, 
			serverPaging: true,
			serverFiltering: true,
			serverSorting: true,
			schema: {
				data: 'data',
				total: 'count'
			}
		},
		label: (objeto.label) ? { content: objeto.label } : false,
		change: objeto.change,
		optionLabel: objeto.option,
		select: objeto.select,
		deselect: objeto.deselect,
		close: objeto.close
	});
	
	objeto.input.data("kendoDropDownList").wrapper.css('margin', 0);
}

function kendoMultiSelect(objeto){
	
	if (objeto.input.data("kendoMultiSelect")) {
		console.log('Ya existe el kendoMultiSelect '+ objeto.input.attr('id'));
		return false;
	}

	objeto.input.kendoMultiSelect({
		autoClose: false,
		enable: (objeto.enable) ? objeto.enable : true ,
		filter: "contains",
		fillMode: "flat",
		rounded: "large",
		autoBind: false,
		noDataTemplate: '<div class="ui mini basic red label center aligned">Sin Datos</div>',
		optionLabelTemplate: '<div class="ui mini basic blue label fluid center aligned">'+objeto.option+'</div>',
		dataTextField: objeto.text,
		dataValueField: objeto.value,
		height: 300,
		placeholder: objeto.placeholder,
		dataSource: 
		(objeto.dataSource) ? 
			objeto.dataSource 
		: 
		{ transport: 
			{ read: { 
				url: objeto.url, 
				dataType: "jsonp",
				type:'post'
				}, 
				parameterMap: function(options){
					
					let params = JSON.stringify($.makeArray(options));
					options = {};
					options.params = params;
					options.table = objeto.table;
					
					return options;
				} 
			}, 
			pageSize: 20, 
			serverPaging: true,
			serverFiltering: true,
			serverSorting: true,
			schema: {
				data: 'data',
				total: 'count'
			}
		},
		label: (objeto.label) ? { content: objeto.label } : false,
		change: objeto.change,
		optionLabel: objeto.option,
		select: objeto.select,
		deselect: objeto.deselect,
		close: objeto.close
	});

	objeto.input.data("kendoMultiSelect").wrapper.css('margin', 0);
	
} // kendo Ui - Jquery

function FormValidation(objeto){  // fomantic Ui - semantic
	
	objeto.form.form({
		on: 'change',
		preventLeaving: true,
		inline: true,
		fields: objeto.rules,
		keyboardShortcuts: false,
		onSuccess: function(event, fields) {
			event.preventDefault(); // Prevenir el envío del formulario

			let loading = objeto.modal.dimmer({
				closable: true,
				displayLoader: true,
				loaderVariation: 'slow blue medium elastic',
				loaderText: 'Cargando...'
			}).dimmer('show');
			
			$.ajax({
				method: 'post',
				url: objeto.url,
				data: { datos: JSON.stringify(fields), table: objeto.table } 
			}).done(function(jsn){
				
				$.toast({
					class: (jsn.status == 1) ? 'error' : 'success',
					message: (jsn.status == 1) ? jsn.error : jsn.success,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				if(jsn.status == 1){

					objeto.form.form('add prompt', jsn.field, 'El valor ingresado ya existe');
				}
				
				if(jsn.status == 2){
					
					(!objeto.closeModal && objeto.closeModal != false) ?  objeto.modal.modal('hide') : '';
					(objeto.grid && objeto.grid.data('kendoGrid')) ? objeto.grid.data('kendoGrid').dataSource.read() : ''; 
					(objeto.view && objeto.view.data('kendoListView')) ? objeto.view.data('kendoListView').dataSource.read() : ''; 
					(!objeto.clear && objeto.clear != false) ? objeto.form.form('clear') : '';

					(objeto.success) ? objeto.success(jsn) : '';
					
				}
				
				loading.dimmer('hide');
				
			});
			
		},
		onFailure: function(formErrors, fields) {

			$.toast({
				class: 'warning',
				message: 'Error de datos',
				displayTime: 5000,
				showProgress: 'bottom',
				classProgress: 'black'
			});
			
			return false; // Prevenir el envío del formulario
		},
		text: {
			and				   : 'y'
		},
		prompt: {
			range                : '{name} debe estar en un rango de {min} a {max}',
			maxValue             : '{name} debe tener un valor máximo de {ruleValue}',
			minValue             : '{name} debe tener un valor mínimo de {ruleValue}',
			empty                : '{name} debe tener un valor',
			checked              : '{name} debe ser comprobado',
			email                : '{name} debe ser un correo electrónico válido',
			url                  : '{name} debe ser una url válida',
			regExp               : '{name} no está formateado correctamente',
			integer              : '{name} debe ser un número entero',
			decimal              : '{name} debe ser un número decimal',
			number               : '{name} debe ser un número',
			is                   : '{name} debe ser \'{ruleValue}\'',
			isExactly            : '{name} debe ser exactamente \'{ruleValue}\'',
			not                  : '{name} no se puede establecer en \'{ruleValue}\'',
			notExactly           : '{name} no puede ser exactamente igual a \'{ruleValue}\'',
			contain              : '{name} no puede contener \'{ruleValue}\'',
			containExactly       : '{name} no puede contener exactamente \'{ruleValue}\'',
			doesntContain        : '{name} debe contener \'{ruleValue}\'',
			doesntContainExactly : '{name} debe contener exactamente \'{ruleValue}\'',
			minLength            : '{name} debe tener al menos {ruleValue} caracteres',
			exactLength          : '{name} debe tener exactamente {ruleValue} caracteres',
			maxLength            : '{name} no puede tener más de {ruleValue} caracteres',
			size                 : '{name} debe tener una longitud entre {min} y {max} caracteres',
			match                : '{name} debe coincidir con el campo {ruleValue}',
			different            : '{name} debe tener un valor diferente al campo {ruleValue}',
			creditCard           : '{name} debe ser un número de tarjeta de crédito válido',
			minCount             : '{name} debe tener al menos {ruleValue} opciones',
			exactCount           : '{name} debe tener exactamente {ruleValue} opciones',
			maxCount             : '{name} debe tener {ruleValue} o menos opciones',
			addErrors            : '{name}: {error}'
		}
	});
	
	let formValues = objeto.form.serializeArray(); // obtiene todos inputs y values que tengan asignado un name
	
	$.each(formValues, function(index, element){
		
		let validation = objeto.form.find('[name="'+element.name+'"]').data('validation'); // recibir las validaciones asignadas en data-validation
		
		(validation) ? objeto.form.form('add rule', element.name, validation.replace(/\s+/g, "").split(',')) : ''; // asignar las validaciones al form
		
		let optional = objeto.form.find('[name="'+element.name+'"]').data('optional'); // verificar si tiene el data-optional
		
		(optional) ? objeto.form.form('add rule', element.name, { optional: true }) : ''; // asignar el atributo optional dentro del form validation
		
	});

	objeto.form.on('keydown', 'input', function (event) {
		if (event.key === 'Enter') {
			event.preventDefault(); // Evita el envío del formulario
			
		}
	});

}

function ExcelKendoGrid(variable){
		
	$("#Listado"+variable).data("kendoGrid").saveAsExcel();
	
}

function TableKendo(data){
	
	if ($("#Listado"+data.variable).data("kendoGrid")) {
		console.log('Ya existe el Kendo Grid '+ data.variable);
		return false;
		
	}
	
	kendo.culture("es-PE");
	
	data.input.kendoGrid({
		autoBind: (data.autoBind !== '') ? data.autoBind : true,
		toolbar: (data.template) ? [{ template: data.template }] : '',
		excel: {
			allPages: true,
			filterable: true,
			filename: "Name.xlsx" 
			
		},
		excelExport: function(e) {
			var sheet = e.workbook.sheets[0];
			sheet.title = 'Registros '+data.variable;
			
		},
		dataSource: new kendo.data.DataSource({
			transport: {
				read: {
					url: data.url,
					dataType: "jsonp",
					type:'post'
					
				},
				parameterMap: data.parameterMap
			},
			pageSize: 50,//100
			serverPaging: true,
			serverFiltering: true,
			serverSorting: true,
			schema: {
				data: 'data',
				total: 'count',
				model: data.fields
			},
		}),
		detailInit: (data.detailInit) ? data.detailInit : '',
		columns: data.columns,
		height: data.height,
		filterable: {
			messages: {
				info: "Filtrar Lista:", // sets the text on top of the Filter menu
				filter: "Filtrar", // sets the text for the "Filter" button
				clear: "Limpiar", // sets the text for the "Clear" button
				isTrue: "custom is true", // sets the text for "isTrue" radio button
				isFalse: "custom is false", // sets the text for "isFalse" radio button
				and: "Y",
				or: "O"
				
			},
			operators: {
				string: {
					eq: "Igual a",
					neq: "No es igual a",
					startswith: "Empieza con",
					contains: "Contiene",
					endswith: "Termina con"
					
				},
				number: {
					eq: "Igual a",
					neq: "No es igual a",
					gte: "Es mayor o igual a",
					gt: "Es mayor que",
					lte: "Es menor o igual que",
					lt: "Es menor que"
					
				},
				date: {
					eq: "Es igual a",
					neq: "No es igual a",
					gte: "Es después o igual a",
					gt: "Es después",
					lte: "Es anterior o igual a",
					lt: "Es anterior a"
					
				},
				enums: {
					eq: "Es igual a",
					neq: "No es igual a"
					
				}
				
			}
			
		},
		groupable: (data.groupable) ? { messages: { empty: "Arrastre o Seleccione" } } : false,
		scrollable: {
			endless: true
		},
		sortable: {
			mode: "multiple",
			allowUnsort: true
		},
		pageable: {
			refresh: true,
			previousNext: false,
			numeric: false,
			messages: {
				display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
				empty: '<div class="ui basic red label">No se encontraron registros</div>'	
			}
		},
		columnMenu: {
			autoSize: true,
			componentType: "modern",
			messages: {
				columns: "Elegir Columnas",
				filter: "Filtros",
				apply: "Aplicar",
				reset: "Limpiar",
				sortAscending: "Orden Ascendente (asc)",
				sortDescending: "Orden Descendente (desc)",
				and: "Y",
				or: "O"
				
			}
			
		},
		reorderable: (data.reorderable) ?  { rows : { clickMoveClick: true } } : false,
		rowReorder: function(e) {

			$.toast({
				message: 'Reordenaste una fila',
				class : 'teal',
				className: {
					toast: 'ui message'
				}
			});
		
		},
		dataBound: data.dataBound
		
	}).data("kendoGrid");
	
	data.input.find('table').css('min-width', '100%');
	data.input.find('.k-toolbar-item').css('width', '100%');
	
} // Kendo Ui - Jquery



</script>
<?php } ?>