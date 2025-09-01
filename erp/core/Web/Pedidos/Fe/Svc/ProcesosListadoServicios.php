  <?php
	/* Class que agrupa procesos del listado de atencion. /pedidos/wsg/procesos-listado-servicios/funcion */

	class Pedidos_Fe_Svc_ProcesosListadoServicios
	{
		public function listadoServicios()
		{
			$callback = $_GET['callback'];

			if ($_POST['params'] != '') {
				$_SESSION['mod_pedidos']['listado_servicios']['filters'] = $_POST['params'];
				$params = json_decode($_POST['params']);
			}

			$tblUsuario = new Usuarios_Ds_Usuario();
			$tblServicios = new Pedidos_Ds_Servicio();
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			// Tipo de usuario
			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SERVICIOS);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_SERVICIOS);
			}

			if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) { // Si es administrador
				$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionAdministrador($params);
			} else {
				if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) { // Si es administrador
					if ($tipoUsuario == 3) {
						$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionEncargado($params);
					} else {
						$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionOrigen($params);
					}
				} else {
					if ($tipoUsuario == 3) { // Si es encargado
						$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionEncargado($params);
					} elseif ($tipoUsuario == 2) { // Si es contador
						$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionContador($params);
					} else {
						$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionOrigen($params);
					}
				}
			}

			// Listado de dependientes
			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

			$listaPersonaUsuario = array();

			if (count($rsPersonaUsuario) > 0) {
				foreach ($rsPersonaUsuario as $item) {
					$listaPersonaUsuario[] = $item['usu_id'];
				}
			}

			$listaServicios = array();

			if (count($rsServicios['rs']) > 0) {
				foreach ($rsServicios['rs'] as $item) {
					$tool = '<a id="tool' . $item['ser_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
                    <i class="material-icons">more_vert</i>
                  </a>
                  <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['ser_id'] . '">';

					$tool .= '<li class="mdl-menu__item"><a class="" data-idservicio="' . $item['ser_id'] . '" href="#pedidos/ver-servicio/' . $item['ser_id'] . '"><i class="material-icons">assignment</i> <span>Ver servicio</span></a></li>';

					if ($item['ser_estado'] == SERVICIO_ESTADO_REGISTRADO) {
						$estado = 'Registrado';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . $estado;

						if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						} else {
							if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) {
								if ($item['ser_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
									$tool .= '<li class="mdl-menu__item"><a class="" data-idservicio="' . $item['ser_id'] . '" href="#pedidos/modificar-servicio/' . $item['ser_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar servicio</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="LS_linkIngresarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Ingresar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="LS_lnkEliminarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">delete</i><span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Registrado</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							} else {
								if ($item['ser_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
									$tool .= '<li class="mdl-menu__item"><a class="" data-idservicio="' . $item['ser_id'] . '" href="#pedidos/modificar-servicio/' . $item['ser_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar servicio</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="LS_linkIngresarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Ingresar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a class="LS_lnkEliminarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">delete</i><span>Eliminar</span></a></li>';
								} else {
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Registrado</span></p></li>';
									$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
								}
							}
						}
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_INGRESADO) {
						$estado = 'Ingresado';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . $estado;

						if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						} else {
							if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) {
								if ($tipoUsuario == 3) // Si es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item"><a class="" data-idservicio="' . $item['ser_id'] . '" href="#pedidos/modificar-servicio/' . $item['ser_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar servicio</span></a></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkEliminarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
										} else // Si no tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									} else // Si no es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else // Si no tiene personas a cargo
										{
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									}
								} else // Si no es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item"><a class="" data-idservicio="' . $item['ser_id'] . '" href="#pedidos/modificar-servicio/' . $item['ser_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar servicio</span></a></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else // Si no tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									} else // Si no es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else // Si no tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									}
								}
							} else {
								if ($tipoUsuario == 3) {
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) {
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) {
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else {
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item" ><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									} else {
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) {
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else {
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item" ><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									}
								} else {
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) {
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) {
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else {
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									} else {
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) {
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkAprobarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Aprobar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else {
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									}
								}
							}
						}
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_APROBADO) {
						$estado = 'Aprobado';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lturquoise-_ext"></i> ' . $estado;

						if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Procesar</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						} else {
							if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) {
								if ($tipoUsuario == 3) // Si es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) {
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkProcesarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Procesar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else {
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkProcesarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Procesar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									} else // Si no es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkProcesarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Procesar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else // Si no tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkProcesarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Procesar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									}
								} else // Si no es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else // Si no tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									} else // Si no es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else // Si no tiene personas a cargo
										{
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									}
								}
							} else {
								if ($tipoUsuario == 3) // Si es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) // Si el creador es supervisor de sí mismo
										{
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkProcesarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Procesar</span></a></li>';
											$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else {
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item" ><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									} else // Si no es creador del servicio
									{
										if (in_array($item['ser_usu_id_creador'], $listaPersonaUsuario)) {
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li class="mdl-menu__item"><a class="LS_lnkProcesarServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Procesar</span></a></li>';
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										} else {
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
											$tool .= '<li disabled class="mdl-menu__item" ><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
										}
									}
								} else // Si no es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									} else {
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									}
								}
							}
						}
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_EN_PROCESO) {
						$estado = 'Procesado';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . $estado;

						if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Dar conformidad</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						} else {
							if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) {
								if ($tipoUsuario == 3) // Si es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item"><a class="LS_lnkDarConformidadServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Dar Conformidad</span></a></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									} else // Si no es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Procesado</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									}
								} else // Si no es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item"><a class="LS_lnkDarConformidadServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Dar Conformidad</span></a></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									} else // Si no es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Procesado</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									}
								}
							} else {
								if ($tipoUsuario == 3) // Si es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item"><a class="LS_lnkDarConformidadServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Dar Conformidad</span></a></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									} else // Si no es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Procesado</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									}
								} else // Si no es encargado
								{
									if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['ser_usu_id_creador']) // Si es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item"><a class="LS_lnkDarConformidadServicio" data-idservicio="' . $item['ser_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i><span>Dar Conformidad</span></a></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									} else // Si no es el creador del servicio
									{
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Procesado</span></p></li>';
										$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
									}
								}
							}
						}
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_CONFORME) {
						$estado = 'Conforme';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . $estado;

						if ($item['ser_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) // SI ES EL CREADOR DEL SERVICIO
						{
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Conforme</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						} else {
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar servicio</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">assignment_turned_in</i> <span>Conforme</span></p></li>';
							$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						}
					}

					$tool .= '</ul>';

					$listaServicios[] = [
						'tool'				=> $tool,
						'ser_id' 		=> $item['ser_id'],
						'empresa' 		=> $item['emp_abreviatura'],
						'localidad'	=> ucwords(mb_strtolower($item['loc_nombre'])),
						'area' 			=> ucwords(mb_strtolower($item['ema_area'])),
						'creador'		=> ucwords(mb_strtolower($item['creador'])),
						'codigo' 		=> $item['ser_codigo'],
						'f_registro' => $item['ser_fecha_registro'],
						'h_registro' => $item['ser_hora_registro'],
						'semana' 		=> $item['pds_numero'],
						'estado' 		=> $estado,
						'tpl_estado' => $tplEstado
					];
				}
			}

			$response = array('data' => $listaServicios, 'count' => $rsServicios['total']);

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function listadoServiciosDetalle()
		{
			$callback = $_GET['callback'];

			$idServicio = $_POST['idServicio'];

			$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

			$rsServicioDetalle = $tblServicioDetalle->getServicioItems($idServicio);

			$listadoServicioDetalle = [];

			if (count($rsServicioDetalle) > 0) {
				foreach ($rsServicioDetalle as $item) {
					$listadoServicioDetalle[] = [
						'tipo'				=> $item['set_nombre'],
						'descripcion'	=> $item['sed_itm_nombre'],
						'centrocosto'	=> $item['centrocosto'],
						'moneda'			=> $item['tim_descripcion'],
						'importe'			=> $item['sed_itm_precio']
					];
				}
			}

			$response = ['data' => $listadoServicioDetalle, 'count' => count($listadoServicioDetalle)];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function descargarExcelServicios()
		{
			$params = $_SESSION['mod_pedidos']['listado_servicios']['filters'];

			if ($params != '') {
				$params = json_decode($params);
			}

			$tblServicios = new Pedidos_Ds_Servicio();
			$tblUsuario = new Usuarios_Ds_Usuario();

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SERVICIOS);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_SERVICIOS);
			}

			if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) { // SI ES ADMINISTRADOR
				$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionAdministrador($params);
			} else {
				if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) { // SI ES ADMINISTRADOR
					$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionAdministrador($params);
				} else {
					if ($_SESSION[FE_USER_SESSION]['usu_almacen'] == 1) { // SI ES DE ALMACÉN
						$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionAlmacen($params);
					} else {
						if ($tipoUsuario == 3) { // SI ES ADMINISTRADOR DE NUEVO FORMA O ENCARGADO
							$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionAdministrador($params);
						}
						if ($tipoUsuario == 2) { // SI ES CONTABLE
							$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionContador($params);
						} else {
							$rsServicios = $tblServicios->getServiciosEmpresaOrganizacionOrigen($params);
						}
					}
				}
			}

			$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
			$xlsTitle = 'Listado de servicios.';
			$xlsCategory = 'Listado de servicios.';

			// Crear nuevo objeto de PHPExcel
			$objPHPExcel = new PHPExcel();

			// Establecer propiedades del documento
			$objPHPExcel->getProperties()->setCreator($xlsCreador)
				->setLastModifiedBy($xlsCreador)
				->setTitle($xlsTitle)
				->setSubject($xlsTitle)
				->setDescription($xlsTitle)
				->setKeywords($xlsCategory)
				->setCategory($xlsCategory);

			$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

			// Agregar título de columnas
			$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A1', 'Codigo')
				->setCellValue('B1', 'Empresa')
				->setCellValue('C1', 'Area')
				->setCellValue('D1', 'Fecha Registro')
				->setCellValue('E1', 'Hora Registro')
				->setCellValue('F1', 'Nro Semana')
				->setCellValue('G1', 'Estado');

			$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->getFont()->setBold(true);
			$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->getFont()->setName('Arial')->setSize(11);
			$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

			$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);

			if (count($rsServicios['rs']) > 0) {
				$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();
				$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
				$tblColaborador = new Personas_Ds_Persona();

				$rowsIni = 2;

				foreach ($rsServicios['rs'] as $item) {
					$estado = '';

					if ($item['ser_estado'] == SERVICIO_ESTADO_REGISTRADO) {
						$estado = 'Registrado';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . $estado;
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_INGRESADO) {
						$estado = 'Ingresado';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . $estado;
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_APROBADO) {
						$estado = 'Aprobado';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lturquoise-_ext"></i> ' . $estado;
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_EN_PROCESO) {
						$estado = 'En proceso';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . $estado;
					} elseif ($item['ser_estado'] == SERVICIO_ESTADO_CONFORME) {
						$estado = 'Conforme';
						$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . $estado;
					}

					if ($item['ser_fecha_registro'] != '' && $item['ser_hora_registro'] != '') {
						$fechaRegistro = new DateTime($item['ser_fecha_registro'] . ' ' . $item['ser_hora_registro']);

						$fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
						$horaRegistroFormat = $fechaRegistro->format('g:i:s a');
					} else {
						$fechaRegistroFormat = '';
						$horaRegistroFormat = '';
					}

					$objPHPExcel->setActiveSheetIndex(0)
						->setCellValueExplicit('A' . $rowsIni, $item['ser_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
						->setCellValue('B' . $rowsIni, $item['emp_nombre'])
						->setCellValue('C' . $rowsIni, $item['ema_area'])
						->setCellValue('D' . $rowsIni, $fechaRegistroFormat)
						->setCellValue('E' . $rowsIni, $horaRegistroFormat)
						->setCellValue('F' . $rowsIni, $item['pds_numero'])
						->setCellValue('G' . $rowsIni, $estado);

					$objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':G' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

					$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

					$rowsIni++;

					$objPHPExcel->setActiveSheetIndex(0)
						->setCellValue('B' . $rowsIni, 'Servicio')
						->setCellValue('C' . $rowsIni, 'Cod C.Costo')
						->setCellValue('D' . $rowsIni, 'C.Costo')
						->setCellValue('E' . $rowsIni, 'Tipo Servicio')
						->setCellValue('F' . $rowsIni, 'Moneda')
						->setCellValue('G' . $rowsIni, 'Importe');

					$objPHPExcel->getActiveSheet()->getStyle('B' . $rowsIni . ':G' . $rowsIni)->getFont()->setBold(true);
					$objPHPExcel->getActiveSheet()->getStyle('B' . $rowsIni . ':G' . $rowsIni)->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

					$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
					$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
					$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
					$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
					$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
					$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);

					$rowsIni++;

					$rsServicioDetalle = $tblServicioDetalle->getServicioItems($item['ser_id']);

					foreach ($rsServicioDetalle as $itemDetalle) {
						if ($itemDetalle['det_persona_id'] == 0) {
							$rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $itemDetalle['det_ema_id_origen']));

							if ($rsEmpresaArea !== FALSE) {
								$nombreColaborador = ucwords(mb_strtolower($rsEmpresaArea['ema_area']));
							}
						} else {
							$rsColaborador = $tblColaborador->getPersonaById($itemDetalle['det_persona_id']);

							if ($rsColaborador !== FALSE) {
								$nombreColaborador = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
							}
						}

						if ($itemDetalle['tim_descripcion'] == '') {
							$moneda = '---';
							$importe = '---';
						} else {
							$moneda = $itemDetalle['tim_descripcion'];
							$importe = $itemDetalle['sed_itm_precio'];
						}

						$objPHPExcel->setActiveSheetIndex(0)
							->setCellValue('B' . $rowsIni, $itemDetalle['sed_itm_nombre'])
							->setCellValueExplicit('C' . $rowsIni, $itemDetalle['ecc_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
							->setCellValue('D' . $rowsIni, $itemDetalle['ecc_descripcion'])
							->setCellValue('E' . $rowsIni, $itemDetalle['set_nombre'])
							->setCellValue('F' . $rowsIni, $moneda)
							->setCellValue('G' . $rowsIni, $importe);

						$rowsIni++;
					}

					$rowsIni++;
				}
			}

			//nombre xlsx
			$fechaGeneracion = new DateTime();

			$nombreXlsx = 'listado-de-servicios-' . $fechaGeneracion->format('U');

			// Rename worksheet
			//$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
			// Set active sheet index to the first sheet, so Excel opens this as the first sheet
			$objPHPExcel->setActiveSheetIndex(0);
			// Redirect output to a client’s web browser (Excel2007)
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
			header('Cache-Control: max-age=0');
			// If you're serving to IE 9, then the following may be needed
			header('Cache-Control: max-age=1');
			// If you're serving to IE over SSL, then the following may be needed
			header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
			header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
			header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
			header('Pragma: public'); // HTTP/1.0
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
			ob_end_clean();
			$objWriter->save('php://output');
			exit();
		}

		public function ingresarServicio()
		{
			$idServicio = $_POST['idServicio'];

			if ($idServicio != '') {
				$tblServicio = new Pedidos_Ds_Servicio();

				$tblServicio->actualizarEstado($idServicio, 1); // Actualiza al estado INGRESADO
			}
		}

		public function aprobarServicio()
		{
			$idServicio = $_POST['idServicio'];

			if ($idServicio != '') {
				$tblServicio = new Pedidos_Ds_Servicio();

				$tblServicio->actualizarEstado($idServicio, 2); // Actualiza al estado APROBADO
			}
		}

		public function contenidoProcesamientoServicio()
		{
			Pedidos_Fe_Wgt_ListaDetalleServicioProcesamiento::render();
		}

		public function procesarServicio()
		{
			header('Content-Type: application/json');

			$idServicio = $_POST['PS_iptIdServicio'];

			if ($idServicio == '') {
				$error['PS_iptIdServicio'] = 'No esta definido el servicio';
			}

			if (count($_POST['PS_iptIdItem']) > 0) {
				foreach ($_POST['PS_iptIdItem'] as $item) {
					if ($_POST['PS_iptTipoMoneda' . $item] == '0') {
						$error['PS_iptTipoMoneda' . $item] = 'Seleccione una opción';
					}

					if ($_POST['PS_iptCosto' . $item] == '') {
						$error['PS_iptCosto' . $item] = 'Ingrese el monto';
					}
				}
			} else {
				$error['error_general'] = 'No estan definidos los items';
			}

			if (count($error) > 0) {
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();
			$fechaRegistro = new DateTime();

			// Detalle del servicio
			foreach ($_POST['PS_iptIdItem'] as $item) {
				$datosServicioDetalle = [
					'sed_tim_id' => $_POST['PS_iptTipoMoneda' . $item],
					'sed_itm_precio' => $_POST['PS_iptCosto' . $item]
				];

				$tblServicioDetalle->update($datosServicioDetalle, ['conditions' => 'sed_id = ?', 'bind' => [$item]]);
			}

			$tblServicio = new Pedidos_Ds_Servicio();

			$tblServicio->actualizarEstado($idServicio, 3); // Actualiza al estado EN PROCESO

			$response = ['status' => 2];

			echo json_encode($response);

			exit();
		}
		/*
    public function contenidoConformidadServicio()
    {
    	Pedidos_Fe_Wgt_ListaDetalleServicioConformidad::render();
    }
    */

		public function darConformidadServicio()
		{
			$idServicio = $_POST['idServicio'];

			if ($idServicio != '') {
				$tblServicio = new Pedidos_Ds_Servicio();

				$tblServicio->actualizarEstado($idServicio, 4); // Actualiza al estado CONFORME
				/*
      	$tblServicio = new Pedidos_Ds_Servicio();
      	$tblServicioCalificacion = new Pedidos_Ds_ServicioCalificacion();

      	$fechaRegistro = new DateTime();

      	foreach ($_POST['AS_iptIdItem'] as $item)
	      {
	        $datosServicioCalificacion = ['serc_ser_id' => $idServicio,
	        															'serc_sed_id' => $item,
      																	'serc_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
      																	'serc_estado' => 4,
      																	'serc_observacion' => $_POST['AS_iptObservacion'][$item],
      																	'serc_fecha_registro'=> $fechaRegistro->format('Y-m-d H:i:s')];

      		$tblServicioCalificacion->insert($datosServicioCalificacion);
	      }

        $tblServicio->actualizarEstado($idServicio, 4); // Actualiza al estado CONFORME

        $response = ['status' => 2];

      	echo json_encode($response);

      	exit();
      	*/
			}
		}

		public function eliminarServicio()
		{
			if ($_POST['idServicio'] != '') {
				//registro sucesos
				global $scs;

				$tblServicio = new Pedidos_Ds_Servicio();
				$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

				$tblServicio->update(['ser_eliminado' => 1], ['conditions' => 'ser_id = ?', 'bind' => [$_POST['idServicio']]]);

				$rsServicioDetalle = $tblServicioDetalle->getAll(['sed_ser_id' => $_POST['idServicio']]);

				/*registrar suceso*/
				$scs->registrarSuceso(PROC_SERVICIO, $_POST['idServicio'], HITO_SERVICIO_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

				if (count($rsServicioDetalle) > 0) {
					foreach ($rsServicioDetalle as $item) {
						$tblServicioDetalle->update(['sed_eliminado' => 1], ['conditions' => 'sed_id = ?', 'bind' => [$_POST['idServicio']]]);

						/*registrar suceso*/
						$scs->registrarSuceso(PROC_SERVICIO_ITEM, $item['sed_id'], HITO_SERVICIO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
					}
				}
			}
		}

		public function verDatosAdicionales()
		{
			Pedidos_Fe_Wgt_ServicioItemVerDatosAdicionales::render();
		}

		//jsn para filtros

		public function jsonEstados()
		{
			header('Content-Type: application/json');

			$jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
			$jsonEstado[] = ['id' => '1', 'name' => 'Ingresado'];
			$jsonEstado[] = ['id' => '2', 'name' => 'Aprobado'];
			$jsonEstado[] = ['id' => '3', 'name' => 'Validado'];

			echo json_encode($jsonEstado);
		}

		public function jsonSemanas()
		{
			header('Content-Type: application/json');

			$tblPeriodo = new Main_Ds_Periodo();
			$rsPeriodo = $tblPeriodo->getPeriodoActual();

			$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
			$rsSemanas = $tblPeriodoSemana->getAll(['pds_prd_id' => $rsPeriodo['prd_id']]);

			$jsonSemanas = [];

			if (count($rsSemanas) > 0) {
				foreach ($rsSemanas as $semana) {
					$jsonSemanas[] = ['id' => $semana['pds_id'], 'name' => $semana['pds_numero']];
				}
			}

			echo json_encode($jsonSemanas);
		}
	}
