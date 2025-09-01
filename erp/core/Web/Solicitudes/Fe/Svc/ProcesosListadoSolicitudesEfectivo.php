<?php
/* Class que agrupa procesos del listado de atencion de solicitudes de efectivo. /programacion/wsg/procesos-solicitudes-efectivo/funcion */

class Solicitudes_Fe_Svc_ProcesosListadoSolicitudesEfectivo
{
	public function listadoSolicitudesEfectivo()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_solicitudes']['listado_solicitudes_efectivo']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
		$tblPersonaPersona = new Personas_Ds_PersonaPersona();
		$tblSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();

		// Obtengo el tipo de usuario
		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SOLICITUDES_EFECTIVO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_SOLICITUDES_EFECTIVO);
		}

		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) { // Si es administrador
			$rsSolicitudes = $tblSolicitudEfectivo->getSolicitudesEfectivoAdministrador($params);
		} else {
			if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) { // Si es administrador
				if ($tipoUsuario == 1) { // Si es operador
					$rsSolicitudes = $tblSolicitudEfectivo->getSolicitudesEfectivoOrigen($params);
				} elseif ($tipoUsuario == 2) { // Si es de finanzas
					$rsSolicitudes = $tblSolicitudEfectivo->getSolicitudesEfectivoFinanzas($params);
				}
			} else { // Si no es administrador
				if ($tipoUsuario == 1) { // Si es operador
					$rsSolicitudes = $tblSolicitudEfectivo->getSolicitudesEfectivoOrigen($params);
				} elseif ($tipoUsuario == 2) { // Si es de finanzas
					$rsSolicitudes = $tblSolicitudEfectivo->getSolicitudesEfectivoFinanzas($params);
				}
			}
		}

		// Obtengo la lista de dependientes
		$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

		$listaPersonaUsuario = array();

		if (count($rsPersonaUsuario) > 0) {
			foreach ($rsPersonaUsuario as $item) {
				$listaPersonaUsuario[] = $item['usu_id'];
			}
		}

		$listaSolicitudes = [];

		if (count($rsSolicitudes['rs']) > 0) {
			foreach ($rsSolicitudes['rs'] as $item) {
				$tool = '<a id="tool' . $item['sef_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
                  <i class="material-icons">more_vert</i>
                </a>
                <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['sef_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/ver-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">assignment</i> <span>Ver solicitud</span></a></li>';

				if ($item['sef_estado'] == SOLICITUD_EFECTIVO_ESTADO_REGISTRADO) {
					$estado = 'Registrado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . $estado;

					if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></p></li>';
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					} else {
						if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) {
							if ($tipoUsuario == 1) // Si es operador
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkIngresarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								}
							} elseif ($tipoUsuario == 2) // Si es de finanzas
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkIngresarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								}
							}
						} else {
							if ($tipoUsuario == 1) // Si es operador
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkIngresarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							} elseif ($tipoUsuario == 2) // Si es de finanzas
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkIngresarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							}
						}
					}
				} elseif ($item['sef_estado'] == SOLICITUD_EFECTIVO_ESTADO_INGRESADO) {
					$estado = 'Ingresado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . $estado;

					if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					} else {
						if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) {
							if ($tipoUsuario == 1) // Si es operador 
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkAprobarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkAprobarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							} elseif ($tipoUsuario == 2) // Si es de finanzas 
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkAprobarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkAprobarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							}
						} else {
							if ($tipoUsuario == 1) // Si es operador 
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador
								{
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkAprobarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} else {
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							} elseif ($tipoUsuario == 2) // Si es de finanzas 
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkAprobarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} else {
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
									$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							}
						}
					}
				} elseif ($item['sef_estado'] == SOLICITUD_EFECTIVO_ESTADO_APROBADO) {
					$estado = 'Aprobado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lturquoise-_ext"></i> ' . $estado;

					if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregar</span></p></li>';
						$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					} else {
						if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) {
							if ($tipoUsuario == 1) // Si es operador
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregar</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregar</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} else {
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregar</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							} elseif ($tipoUsuario == 2) // Si es de finanzas
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEntregarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Hacer entrega</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li class="mdl-menu__item"><a class="" data-idsolicitud="' . $item['sef_id'] . '" href="#solicitudes/modificar-solicitud-efectivo/' . $item['sef_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEntregarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Hacer entrega</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEliminarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEntregarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Hacer entrega</span></a></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							}
						} else {
							if ($tipoUsuario == 1) // Si es operador
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregar</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregar</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} else {
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregar</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							} elseif ($tipoUsuario == 2) // Si es de finanzas
							{
								if ($item['sef_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // Si es el creador de la solicitud de efectivo
								{
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEntregarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Hacer entrega</span></a></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} elseif (in_array($item['sef_usu_id_creador'], $listaPersonaUsuario)) // Si tiene dependientes
								{
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEntregarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Hacer entrega</span></a></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								} else {
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar solicitud</span></p></li>';
									$tool .= '<li class="mdl-menu__item"><a class="SE_linkEntregarSolicitud" data-idsolicitud="' . $item['sef_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Hacer entrega</span></a></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							}
						}
					}
				} elseif ($item['sef_estado'] == SOLICITUD_EFECTIVO_ESTADO_ENTREGADO) {
					$estado = 'Entregado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . $estado;

					$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Entregado</span></p></li>';
					$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
					$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
				} elseif ($item['sef_estado'] == SOLICITUD_EFECTIVO_ESTADO_TERMINADO) {
					$estado = 'Terminado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . $estado;

					$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Terminado</span></p></li>';
					$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
					$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
				}

				$tool .= '</ul>';

				$listaSolicitudes[] = [
					'tool' 					=> $tool,
					'idsolicitud' 	=> $item['sef_id'],
					'periodo' 			=> $item['prd_periodo'],
					'codigo'				=> $item['codigo'],
					'semana' 				=> $item['pds_numero'],
					'empresa' 			=> $item['emp_nombre'],
					'area' 					=> $item['ema_area'],
					'localidad' 		=> $item['loc_nombre'],
					'f_registro' 		=> $item['sef_fecha_registro'],
					'h_registro' 		=> $item['sef_hora_registro'],
					'creador' 			=> $item['creador'],
					'estado' 				=> $estado,
					'tpl_estado' 		=> $tplEstado
				];
			}
		}

		$response = array('data' => $listaSolicitudes, 'count' => $rsSolicitudes['total']);

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function ingresarSolicitudEfectivo()
	{
		$idSolicitud = $_POST['idSolicitud'];

		if ($idSolicitud != '') {
			$tblSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();
			$tblSolicitudEfectivo->actualizarEstadoSolicitud($idSolicitud, 1); // Actualiza al estado INGRESADO
		}
	}

	public function aprobarSolicitudEfectivo()
	{
		$idSolicitud = $_POST['idSolicitud'];

		if ($idSolicitud != '') {
			$tblSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();
			$tblSolicitudEfectivo->actualizarEstadoSolicitud($idSolicitud, 2); // Actualiza al estado APROBADO
		}
	}

	public function entregarSolicitudEfectivo()
	{
		$idSolicitud = $_POST['idSolicitud'];

		if ($idSolicitud != '') {
			$tblSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();
			$tblRendicion = new Solicitudes_Ds_SolRendicion();
			$tblPeriodo = new Main_Ds_Periodo();

			$tblSolicitudEfectivo->actualizarEstadoSolicitud($idSolicitud, 3); // Actualiza al estado ENTREGADO

			$rsSolicitudEfectivo = $tblSolicitudEfectivo->getRow(['sef_id' => $idSolicitud]);

			$periodo = $tblPeriodo->getPeriodoActual();
			$fechaRegistro = new DateTime();
			$codigoRendicion = $periodo['prd_periodo'] . '-' . str_pad((int)$rsSolicitudEfectivo['sef_correlativo'], 8, "0", STR_PAD_LEFT);

			$datosRendicion = [
				'sre_sef_id'					=> $idSolicitud,
				'sre_correlativo'			=> (int)$rsSolicitudEfectivo['sef_correlativo'], // Correlativo
				'sre_codigo'					=> $codigoRendicion, // Código 
				'sre_descripcion'			=> '', // Descripción
				'sre_fecha_registro'	=> $fechaRegistro->format('Y-m-d'), // Fecha
				//'sre_hora_registro'		=> $fechaRegistro->format('H:i:s'), // Hora
				'sre_usu_id_revisor'	=> '',
				'sre_estado'					=> 0, // Estado - 0 (Pendiente)
				'sre_eliminado'				=> 0
			];

			$tblRendicion->insert($datosRendicion);

			$response = ['status' => 2];

			echo json_encode($response);

			exit();
		}
	}
}
