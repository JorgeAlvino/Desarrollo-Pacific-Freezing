<?php

class Fondos_Fe_Wgt_ContenidoVerFondo
{
	public function render()
	{
		$idFondo = $_POST['idFondo'];
		$idFondoDetalle = $_POST['idFondoDetalle'];

		$volt = new Volt();
		$volt->test_the_if = true;

		$tblEmpresa = new Empresas_Ds_Empresa();
		$tblLocalidad = new Main_Ds_Localidad();
		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		$tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
		$tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblPersona = new Personas_Ds_Persona();
		$tblPeriodo = new Main_Ds_Periodo();
		$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
		$tblPrioridad = new Main_Ds_Prioridad();
		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
		$tblPersonaPersona = new Personas_Ds_PersonaPersona();
		$tblFondoTipo = new Fondos_Ds_FondoTipo();
		$tblFondo = new Fondos_Ds_Fondo();
		$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
		$tblFondoAccion = new Fondos_Ds_FondoAccion();

		$rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);
		$rsFondoTotal = $tblFondo->getNumeroSumatoriaItemsFondo($idFondo);
		$fechaRegistro = new DateTime($rsFondo['fon_fecha_registro'] . ' ' . $rsFondo['fon_hora_registro']);

		if ($rsFondo !== FALSE) {
			switch ($rsFondo['fon_estado']) {
				case FONDO_ESTADO_ID_REGISTRADA:
					$estadoFondo = FONDO_ESTADO_FORMAT_REGISTRADO;
					break;
				case FONDO_ESTADO_ID_INGRESADO:
					$estadoFondo = FONDO_ESTADO_FORMAT_INGRESADO;
					break;
				case FONDO_ESTADO_ID_APROBADO:
					$estadoFondo = FONDO_ESTADO_FORMAT_APROBADO;
					break;
				case FONDO_ESTADO_ID_DESAPROBADO:
					$estadoFondo = FONDO_ESTADO_FORMAT_DESAPROBADO;
					break;
				case FONDO_ESTADO_ID_EN_PROCESO:
					$estadoFondo = FONDO_ESTADO_FORMAT_EN_PROCESO;
					break;
				case FONDO_ESTADO_ID_CANCELADO:
					$estadoFondo = FONDO_ESTADO_FORMAT_CANCELADO;
					break;
				case FONDO_ESTADO_ID_COMPLETADO:
					$estadoFondo = FONDO_ESTADO_FORMAT_COMPLETADO;
			}

			$rsFondo['fon_estado_format'] = $estadoFondo;

			$rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsFondo['fon_usu_id_creador']);
			$rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
			$rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
			$rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
			$rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
			$rsPersonaCreador['foa_tipo_registrado'] = 'REGISTRADO';
			$rsPersonaCreador['fon_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
			$rsPersonaCreador['fon_hora_registro_format'] = $fechaRegistro->format('H:i:s');

			$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsFondo['fon_emp_id']));
			$rsLocalidad = $tblLocalidad->getRow(array('loc_id' => $rsFondo['fon_loc_id']));
			$rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $rsFondo['fon_ema_id']));
			$rsPrpTipoPago = $tblPrpTipoPago->getRow(['ptp_id' => $rsFondo['fon_ptp_id']]);
			$rsPrpFormaPago = $tblPrpFormaPago->getRow(['pfp_id' => $rsFondo['fon_pfp_id']]);
			$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);
			$rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsFondo['fon_prd_id']]);
			$rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getPeriodoSemanaActual($rsFondo['fon_pdi_id']);

			$rsFondoDetalle = $tblFondoDetalle->getFondoItems($rsFondo['fon_id']);

			$rsFondoAcciones = $tblFondoAccion->getAllInOrder(['foa_fon_id' => $idFondo], 'foa_id');

			$listaPersonaAcciones = [];

			if (count($rsFondoAcciones) > 0) {
				foreach ($rsFondoAcciones as $itemAccion) {
					$rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['foa_usu_id_creador']);

					$rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
					$rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
					$rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
					$rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

					$fechaAccion = new DateTime($itemAccion['foa_fecha_registro'] . ' ' . $itemAccion['foa_hora_registro']);
					$rsPersona['foa_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
					$rsPersona['foa_hora_registro_format'] = $fechaAccion->format('H:i:s');

					if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_INGRESADO) {
						$rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_INGRESADO;
					}
					if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_APROBADO) {
						$rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_APROBADO;
					}
					if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_DESAPROBADO) {
						$rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_DESAPROBADO;
					}
					if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_EN_PROCESO) {
						$rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_EN_PROCESO;
					}
					if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_CANCELADO) {
						$rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_CANCELADO;
					}
					if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_COMPLETADO) {
						$rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_COMPLETADO;
					}
					if ($itemAccion['foa_observacion'] != '') {
						$rsPersona['foa_observacion'] = $itemAccion['foa_observacion'];
					}

					$listaPersonaAcciones[] = $rsPersona;
				}
			}

			$rsPrioridad = $tblPrioridad->getRow(['pri_id' => $rsFondo['fon_pri_id']]);
			$rsFondoTipo = $tblFondoTipo->getRow(['fot_id' => $rsFondo['fon_fot_id']]);

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
			}

			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);

			if (count($rsPersonaUsuario) > 0) {
				foreach ($rsPersonaUsuario as $item) {
					$listaPersonaUsuario[] = $item['usu_id'];
				}
			}

			if (in_array($rsFondo['fon_usu_id_creador'], $listaPersonaUsuario)) {
				$supervisorOperador = 1;
			} else {
				$supervisorOperador = 0;
			}

			// Para botones de antes y después
			$previous = $tblFondo->showPreviousFondo($idFondo, $tipoUsuario);
			$next = $tblFondo->showNextFondo($idFondo, $tipoUsuario);
		}

		$volt->idFondoDetalle = $idFondoDetalle;
		$volt->rsEmpresa = $rsEmpresa;
		$volt->rsLocalidad = $rsLocalidad;
		$volt->rsEmpresaArea = $rsEmpresaArea;
		$volt->rsPrpTipoPago = $rsPrpTipoPago;
		$volt->rsPrpFormaPago = $rsPrpFormaPago;
		$volt->rsFctTipoMoneda = $rsFctTipoMoneda;
		$volt->rsPeriodo = $rsPeriodo;
		$volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
		$volt->rsUsuarioPersona = $rsUsuarioPersona;
		$volt->rsFondo = $rsFondo;
		$volt->rsFondoTotal = $rsFondoTotal;
		$volt->rsFondoDetalle = $rsFondoDetalle;
		$volt->listaPersonaAcciones = $listaPersonaAcciones;
		$volt->rsPersonaCreador = $rsPersonaCreador;
		$volt->rsPrioridad = $rsPrioridad;
		$volt->rsFondoTipo = $rsFondoTipo;
		$volt->tipoUsuario = $tipoUsuario;
		$volt->supervisorOperador = $supervisorOperador;
		$volt->previous = $previous['fon_id'];
		$volt->next = $next['fon_id'];

		echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_fondo.tpl');
	}
}
