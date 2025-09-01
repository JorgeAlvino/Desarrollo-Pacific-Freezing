<?php

class Usuarios_Fe_Svc_ProcesosListadoUsuario
{
	public function listadoUsuario()
	{
		header('Content-Type: application/json');

		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_usuarios']['listado_usuario']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblUsuario = new Usuarios_Ds_Usuario();

		$rsUsuarios = $tblUsuario->getUsuariosPersonas($params);

		$listadoUsuarios = array();

		if (count($rsUsuarios['rs']) > 0) {
			foreach ($rsUsuarios['rs'] as $item) {
				$tool = '<a id="tool' . $item['usu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['usu_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="LU_lnkFichaUsuario" data-idusuario="' . $item['usu_id'] . '" href="#usuarios/ficha-usuario/' . $item['usu_id'] . '"><i class="material-icons">assignment_ind</i> <span>Ver ficha</span></a></li>';
				$tool .= '<li class="mdl-menu__item"><a class="LU_lnkCambiarClave" data-idusuario="' . $item['usu_id'] . '" href="#"><i class="material-icons">mode_edit</i> <span>Cambiar contraseña</span></a></li>';
				$tool .= '<li class="mdl-menu__item"><a class="" data-idusuario="' . $item['usu_id'] . '" href="#usuarios/configurar-usuario/' . $item['usu_id'] . '"><i class="material-icons">settings</i> <span>Configurar usuario</span></a></li>';
				$tool .= '<li class="mdl-menu__item"><a class="" data-idusuario="' . $item['usu_id'] . '" href="#usuarios/asignacion-permisos/' . $item['usu_id'] . '"><i class="material-icons">lock_outline</i> <span>Asignar permisos</span></a></li>';
				$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LU_lnkAsignarEmpresaAlmacen" data-idusuario="' . $item['usu_id'] . '" data-idpersona="' . $item['prs_id'] . '" href="#"><i class="material-icons">domain</i> <span>Asignar Empresa/Almacén</span></a></li>';

				if ($item['usu_estado'] == 0) {
					$estado = 'REGISTRADO';
					$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
					$tool .= '<li class="mdl-menu__item"><a class="LU_lnkActivarUsuario" data-idusuario="' . $item['usu_id'] . '" href="/usuarios/wsg/procesos-listado-usuario/activar-usuario"><i class="material-icons">check</i> <span>Activar</span></a></li>';
				} elseif ($item['usu_estado'] == 1) {
					$estado = 'ACTIVO';
					$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
					$tool .= '<li class="mdl-menu__item"><a class="LU_lnkBloquearUsuario" data-idusuario="' . $item['usu_id'] . '" href="/usuarios/wsg/procesos-listado-usuario/bloquear-usuario"><i class="material-icons">block</i> <span>Bloquear</span></a></li>';
				} elseif ($item['usu_estado'] == 2) {
					$estado = 'BLOQUEADO';
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
					$tool .= '<li class="mdl-menu__item"><a class="LU_lnkActivarUsuario" data-idusuario="' . $item['usu_id'] . '" href="/usuarios/wsg/procesos-listado-usuario/activar-usuario"><i class="material-icons">check</i> <span>Activar</span></a></li>';
				}

				$tool .= '</ul>';

				$listadoUsuarios[] =	[
					'id_usuario'			=> $item['usu_id'],
					'tool'					=> $tool,
					'usuario'				=> $item['usu_usuario'],
					'documento_identidad'	=> $item['prs_doi_numero'],
					'nombres'				=> ucwords(mb_strtolower($item['prs_nombres'])),
					'apellido_paterno'		=> ucwords(mb_strtolower($item['prs_apellido_paterno'])),
					'apellido_materno'		=> ucwords(mb_strtolower($item['prs_apellido_materno'])),
					'f_registro'			=> $item['usu_fecha_registro'],
					'h_registro'			=> $item['usu_hora_registro'],
					'estado'				=> $estado,
					'tpl_estado'			=> $tplEstado,
					'empresas'				=> $item['ue_emp_abreviaturas'],
				];
			}
		}

		$response = array('data' => $listadoUsuarios, 'count' => $rsUsuarios['total']);
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function listadoUsuarioDependientes()
	{
		header('Content-Type: application/json');

		$callback = $_GET['callback'];
		$idUsuario = $_POST['idUsuario'];

		$tblUsuario = new Usuarios_Ds_Usuario();

		$rsUsuariosDependientes = $tblUsuario->getUsuarioPersonaDependientes($idUsuario);

		$listadoDependientes = array();

		if (count($rsUsuariosDependientes['rs']) > 0) {
			foreach ($rsUsuariosDependientes['rs'] as $item) {
				$listadoDependientes[] = [
					'prs_doi_numero' => $item['prs_doi_numero'],
					'usu_usuario' => $item['usu_usuario'],
					'persona' => ucwords(mb_strtolower($item['persona'])),
					'modulos' => $item['modulos'],
				];
			}
		}

		$response = array('data' => $listadoDependientes, 'count' => $rsUsuariosDependientes['total']);
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function activarUsuario()
	{
		$idUsuario = $_POST['idUsuario'];

		if ($idUsuario != '') {
			$tblUsuario = new Usuarios_Ds_Usuario();
			$tblUsuario->actualizarEstado($idUsuario, 1);
		}
	}

	public function bloquearUsuario()
	{
		$idUsuario = $_POST['idUsuario'];

		if ($idUsuario != '') {
			$tblUsuario = new Usuarios_Ds_Usuario();
			$tblUsuario->actualizarEstado($idUsuario, 2);
		}
	}

	public function cambiarClave()
	{
		(new Usuarios_Fe_Wgt_CambiarClave)->render();
	}

	public function guardarCambioClave()
	{
		header('Content-Type: application/json');

		if ($_POST['NU_iptPassword'] == '') {
			$error['NU_iptPassword'] = 'ingrese la contraseña';
		}

		if (count($error) > 0) {
			$response = array('status' => 1, 'error' => $error);
			echo json_encode($response);
			exit();
		}

		$tblUsuario = new Usuarios_Ds_Usuario();

		$datos = ['id' => $_POST['NU_iptIdUsuario'], 'clave' => $_POST['NU_iptPassword']];

		$tblUsuario->updateClave($datos);

		$response = array('status' => 2);
		echo json_encode($response);
		exit();
	}

	public function asignarEmpresaAlmacen()
	{
		(new Usuarios_Fe_Wgt_AsignarEmpresaAlmacen)->render();
	}

	public function guardarAsiganacionEmpresaAlmacen()
	{
		header('Content-Type: application/json');

		if ($_POST['NU_iptIdUsuario'] != '' && $_POST['NU_iptIdPersona'] != '') {
			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
			$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

			$tblPersonaEmpresa->eliminarSecundarios($_POST['NU_iptIdPersona']);
			$tblPersonaEmpresaOrganizacion->eliminarSecundarios($_POST['NU_iptIdPersona']);

			if (is_array($_POST['NF_iptNodoEmpresa']) && count($_POST['NF_iptNodoEmpresa']) > 0) {
				foreach ($_POST['NF_iptNodoEmpresa'] as $eVal) {
					$datosPersonaEmpresa = ['idPersona' => $_POST['NU_iptIdPersona'], 'idEmpresa' => $eVal];

					$tblPersonaEmpresa->insertarSecundario($datosPersonaEmpresa);

					if (is_array($_POST['NF_iptNodoOrganizacion'][$eVal]) && count($_POST['NF_iptNodoOrganizacion'][$eVal]) > 0) {
						foreach ($_POST['NF_iptNodoOrganizacion'][$eVal] as $oVal) {
							$esAlmacenero = 0;

							foreach ($_POST['NF_iptNodoOrganizacionAlmacenero'][$eVal] as $aVal) {
								if ($oVal == $aVal) {
									$esAlmacenero = 1;
								}
							}

							$datosPersonaEmpresaOrganizacion =	[
								'idPersona' 		=> $_POST['NU_iptIdPersona'],
								'idEmpresa' 		=> $eVal,
								'idOrganizacion'	=> $oVal,
								'esAlmacenero'		=> $esAlmacenero
							];

							$tblPersonaEmpresaOrganizacion->insertarSecundario($datosPersonaEmpresaOrganizacion);
						}
					}
				}
			}

			//cuando se elige almacenes de la empresa donde trabaja

			if (isset($_POST['NU_iptIdEmpresaPrincipal']) && $_POST['NU_iptIdEmpresaPrincipal'] != '') {
				if (is_array($_POST['NF_iptNodoOrganizacion'][$_POST['NU_iptIdEmpresaPrincipal']]) && count($_POST['NF_iptNodoOrganizacion'][$_POST['NU_iptIdEmpresaPrincipal']]) > 0) {
					foreach ($_POST['NF_iptNodoOrganizacion'][$_POST['NU_iptIdEmpresaPrincipal']] as $oVal) {
						$esAlmacenero = 0;

						foreach ($_POST['NF_iptNodoOrganizacionAlmacenero'][$_POST['NU_iptIdEmpresaPrincipal']] as $aVal) {
							if ($oVal == $aVal) {
								$esAlmacenero = 1;
							}
						}

						$datosPersonaEmpresaOrganizacion =	[
							'idPersona' 		=> $_POST['NU_iptIdPersona'],
							'idEmpresa' 		=> $_POST['NU_iptIdEmpresaPrincipal'],
							'idOrganizacion'	=> $oVal,
							'esAlmacenero'		=> $esAlmacenero
						];

						$tblPersonaEmpresaOrganizacion->insertarSecundario($datosPersonaEmpresaOrganizacion);
					}
				}
			}
		}

		$response = array('status' => 2);
		echo json_encode($response);
		exit();
	}

	public function cambiarPerfil()
	{
		(new Usuarios_Fe_Wgt_CambiarPerfil)->render();
	}

	public function guardarCambioPerfil()
	{
		header('Content-Type: application/json');

		if ($_POST['NP_iptPerfil'] == '0') {
			$error['NP_iptPerfil'] = 'Seleccione el perfil';
		}

		if (count($error) > 0) {
			$response = array('status' => 1, 'error' => $error);
			echo json_encode($response);
			exit();
		}

		$tblUsuarioPerfil = new Usuarios_Ds_UsuarioPerfil();

		$datosUsuarioPerfil = ['idUsuario' => $_POST['NU_iptIdUsuario'], 'idPerfil' => $_POST['NP_iptPerfil']];

		$tblUsuarioPerfil->actualizar($datosUsuarioPerfil);

		$response = array('status' => 2);
		echo json_encode($response);
		exit();
	}

	public function jsonEstados()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
		$jsonEstado[] = ['id' => '1', 'name' => 'Activo'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Bloqueado'];

		echo json_encode($jsonEstado);
	}
}
