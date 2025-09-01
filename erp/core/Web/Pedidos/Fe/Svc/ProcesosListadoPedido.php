<?php

class Pedidos_Fe_Svc_ProcesosListadoPedido
{
	public function asignarTipoListado()
	{
		if ($_POST['idTipoLista'] != '') {
			$_SESSION['mod_pedidos']['listado_pedido']['lista_tipo'] = $_POST['idTipoLista'];
		}
	}

	public function listadoPedido()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_pedidos']['listado_pedido']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblPedido = new Pedidos_Ds_Pedido();
		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblPersonaPersona = new Personas_Ds_PersonaPersona();

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_PEDIDO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_PEDIDO);
		}

		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
			$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params);
		} else {
			if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) { // Si es administrador
				$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params);
			} else {
				if ($_SESSION[FE_USER_SESSION]['usu_almacen'] == 1) {
					$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAlmacen($params);
				} else {
					if ($tipoUsuario == 2) { // administrador de nueva forma
						$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params);
					} else {
						$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionOrigen($params);
					}
				}
			}
		}

		//obtengo la lista de dependientes
		$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);
		
		$listaPersonaUsuario = array();

		if (count($rsPersonaUsuario) > 0) {
			foreach ($rsPersonaUsuario as $item) {
				$listaPersonaUsuario[] = $item['usu_id'];
			}
		}

		$listaPedido = array();

		if (count($rsPedidos['rs']) > 0) {
			foreach ($rsPedidos['rs'] as $item) {
				$tool = '<a id="tool' . $item['ped_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['ped_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="LP_lnkVerPedidoX" data-idpedido="' . $item['ped_id'] . '" href="#pedidos/ver-pedido/' . $item['ped_id'] . '"><i class="material-icons">assignment</i> <span>Ver Pedido</span></a></li>';

				if ($item['ped_tipo'] == 1) {
					$tipoPedido = 'Normal';
					$tipo = array('tipoId' => 1, 'tipoNombre' => 'Normal');
				} elseif ($item['ped_tipo'] == 2) {
					$tipoPedido = 'Urgencia';
					$tipo = array('tipoId' => 2, 'tipoNombre' => 'Urgencia');
				} elseif ($item['ped_tipo'] == 3) {
					$tipoPedido = 'Emergencia';
					$tipo = array('tipoId' => 3, 'tipoNombre' => 'Emergencia');
				}

				$estado = '';

				if ($item['ped_estado'] == 0) { // Registrado
					$estado = PEDIDO_ESTADO_REGISTRADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . PEDIDO_ESTADO_REGISTRADO;
					//$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">playlist_add_check</i><span>Atender pedido</span></p></li>';

					if ($item['ped_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
						$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEditarItem" data-idproducto="' . $item['id'] . '" href="#pedidos/modificar-orden-atencion/' . $item['ped_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar pedido</span></a></li>';
						$tool .= '<li class="mdl-menu__item"><a class="OA_lnkEnAprobacionPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/en-aprobacion-pedido"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEliminarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/eliminar-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
					} elseif (in_array($item['ped_usu_id_creador'], $listaPersonaUsuario)) {
						$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEditarItem" data-idproducto="' . $item['id'] . '" href="#pedidos/modificar-orden-atencion/' . $item['ped_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar pedido</span></a></li>';
						/*$tool .= '<li class="mdl-menu__item"><a class="OA_lnkAprobarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/aprobar-pedido"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';*/
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEliminarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/eliminar-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
					} else {
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					}
				} elseif ($item['ped_estado'] == 1) { // Ingresado
					$estado = PEDIDO_ESTADO_INGRESADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . PEDIDO_ESTADO_INGRESADO;

					//$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">playlist_add_check</i><span>Atender pedido</span></p></li>';

					if ($item['ped_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
						//$tool.= '<li class="mdl-menu__item"><a class="LP_lnkEditarItem" data-idproducto="'.$item['id'].'" href="#pedidos/modificar-orden-atencion/'.$item['ped_id'].'"><i class="material-icons">mode_edit</i> <span>Editar pedido</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';

						if (in_array($item['ped_usu_id_creador'], $listaPersonaUsuario)) {
							$tool .= '<li class="mdl-menu__item mdl-menu__iprocesostem--full-bleed-divider"><a class="OA_lnkAprobarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/aprobar-pedido"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
						} else {
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
						}

						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEliminarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/eliminar-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
					} else {
						if (in_array($item['ped_usu_id_creador'], $listaPersonaUsuario)) {
							//$tool.= '<li class="mdl-menu__item"><a class="LP_lnkEditarItem" data-idproducto="'.$item['id'].'" href="#pedidos/modificar-orden-atencion/'.$item['ped_id'].'"><i class="material-icons">mode_edit</i> <span>Editar pedido</span></a></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
							$tool .= '<li class="mdl-menu__item"><a class="OA_lnkAprobarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/aprobar-pedido"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
							$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEliminarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/eliminar-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
						} else {
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						}
					}
				} elseif ($item['ped_estado'] == 2) { //Aprobado
					$estado = PEDIDO_ESTADO_APROBADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . PEDIDO_ESTADO_APROBADO;

					if ($item['ped_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
						//$tool.= '<li class="mdl-menu__item"><a class="LP_lnkEditarItem" data-idproducto="'.$item['id'].'" href="#pedidos/modificar-orden-atencion/'.$item['ped_id'].'"><i class="material-icons">mode_edit</i> <span>Editar pedido</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
						$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="" href="#pedidos/solicitud-atencion/' . $item['ped_id'] . '"><i class="material-icons">description</i> <span>Solicitud de atención</span></a></li>';
						
						$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEliminarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/eliminar-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';

						/*if (in_array($item['ped_usu_id_creador'], $listaPersonaUsuario)) {
							$tool .= '<li class="mdl-menu__item"><a class="LP_lnkEliminarPedido" data-idpedido="' . $item['ped_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/eliminar-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
						} else {
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						}*/
					} else {
						if (in_array($item['ped_usu_id_creador'], $listaPersonaUsuario)) {
							//$tool.= '<li class="mdl-menu__item"><a class="LP_lnkEditarItem" data-idproducto="'.$item['id'].'" href="#pedidos/modificar-orden-atencion/'.$item['ped_id'].'"><i class="material-icons">mode_edit</i> <span>Editar pedido</span></a></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
							//$tool.= '<li class="mdl-menu__item"><a class="LP_lnkEliminarPedido" data-idpedido="'.$item['ped_id'].'" href="/pedidos/wsg/procesos-listado-pedido/eliminar-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
						} else {
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						}
					}
				} elseif ($item['ped_estado'] == 3) { //En Atencion
					$estado = PEDIDO_ESTADO_ATENCION_PARCIAL;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . PEDIDO_ESTADO_ATENCION_PARCIAL;

					$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
					$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';

					if ($item['ped_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
						$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="" href="#pedidos/solicitud-atencion/' . $item['ped_id'] . '"><i class="material-icons">description</i> <span>Solicitud de atención</span></a></li>';
					} else {
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
					}

					$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
				} elseif ($item['ped_estado'] == 4) { //Atendido
					$estado = PEDIDO_ESTADO_ATENDIDO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . PEDIDO_ESTADO_ATENDIDO;

					$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar pedido</span></p></li>';
					$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
					$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">description</i> <span>Solicitud de atención</span></p></li>';
					$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
				}

				$tool .= '</ul>';

				$listaPedido[] = array(
					'id_pedido'		=> $item['ped_id'],
					'tool'			=> $tool,
					'codigo'		=> $item['ped_codigo'],
					'empresa'		=> $item['emp_abreviatura'],
					'organizacion'	=> ucwords(mb_strtolower($item['emo_organizacion'])),
					'area'			=> ucwords(mb_strtolower($item['ema_area'])),
					'f_registro'	=> $item['ped_fecha_registro'],
					'h_registro'	=> $item['ped_hora_registro'],
					'tipoId'		=> (int) $item['ped_tipo'],
					'tipo'			=> $tipo,
					'tipoPedido'	=> $tipoPedido,
					'estado'		=> $estado,
					'tpl_estado'	=> $tplEstado,
					'id_estado'		=> $item['ped_estado'],
					'persona'		=> ucwords(mb_strtolower($item['persona_creador'])),
					'aprobado'		=> ucwords(mb_strtolower($item['persona_aprobado'])),
					'f_aprobado'	=> $item['peb_fecha_registro'],
					'h_aprobado'	=> $item['peb_hora_registro'],
				);
			}
		}

		$response = array('data' => $listaPedido, 'count' => $rsPedidos['total']);

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function listadoPedidoDetalle()
	{
		$callback = $_GET['callback'];
		$idPedido = $_POST['idPedido'];

		$tblPedido = new Pedidos_Ds_Pedido();

		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();

		$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

		$rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($idPedido);

		$listaDatosDetalle = array();

		foreach ($rsPedidoDetalle as $item) {
			$tblColaborador = new Personas_Ds_Persona();

			if ($item['det_persona_id'] == 0) {
				$rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $item['det_ema_id_origen']));

				if ($rsEmpresaArea !== FALSE) {
					$nombreColaborador = ucwords(mb_strtolower($rsEmpresaArea['ema_area']));
				}
			} else {
				$rsColaborador = $tblColaborador->getPersonaById($item['det_persona_id']);

				if ($rsColaborador !== FALSE) {
					$nombreColaborador = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
				}
			}

			if ($item['det_es_nuevo'] == 1) {
				$codigo = '---';
				$nombre = $item['det_articulo_nombre'];
				$precio = '---';
				$medida = '---';
			} else {
				$codigo = $item['articulo_codigo'];
				$nombre = $item['articulo_nombre'];
				$precio = $item['articuli_precio'];
				$medida = $item['articulo_medida'];
			}

			if ($item['det_descontar'] == 1) {
				$tieneDescuento = 'Si';
			} else {
				$tieneDescuento = 'No';
			}

			if ($rsPedido['ped_estado'] == 0) {
				$tool = '<a id="toold' . $item['det_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
				            <i class="material-icons">more_vert</i>
				          </a>
				          <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="toold' . $item['det_id'] . '">
				          	<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LP_lnkModificarItem" data-iddetalle="' . $item['det_id'] . '" data-idempresa="' . $item['det_emp_id_destino'] . '" data-idcolaborador="' . $key . '" href="#"><i class="material-icons">create</i> <span>Modificar item</span></a></li>
				            <li class="mdl-menu__item"><a class="LP_lnkEliminarItem" data-iddetalle="' . $item['det_id'] . '" href="/pedidos/wsg/procesos-listado-pedido/eliminar-item-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
				          </ul>';
			} else {
				$tool = '';
			}

			$listaDatosDetalle[] = array(
				'id_producto' => $item['det_articulo_id'],
				'tool' => $tool,
				'id_detalle' => $item['det_id'],
				'codigo' => $codigo,
				'nombre' => $nombre,
				'cantidad' => $item['det_cantidad'],
				'precio' => $precio,
				'medida' => $medida,
				'descuento' => $tieneDescuento,
				'nro_cuota' => $item['det_nro_cuota'],
				'id_colaborador' => $item['det_persona_id'],
				'colaborador' => $nombreColaborador,
				'cc_codigo' => $item['det_cc_codigo'],
				'cc_descripcion' => $item['det_cc_descripcion'],
				'tipoItem'	=> ($item['det_tipo_item'] != '') ? ($item['det_tipo_item'] == 1) ? 'Consumo':'Compra' : '---'
			);
		}

		$response = array('data' => $listaDatosDetalle);

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function descargarExcelPedido()
	{
		$params = $_SESSION['mod_pedidos']['listado_pedido']['filters'];

		if ($params != '') {
			$params = json_decode($params);
		}

		$tblPedido = new Pedidos_Ds_Pedido();
		$tblUsuario = new Usuarios_Ds_Usuario();

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_PEDIDO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_PEDIDO);
		}

		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
			$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params, true);
		} else {
			if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) { // administrador
				$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params, true);
			} else {
				if ($_SESSION[FE_USER_SESSION]['usu_almacen'] == 1) {
					$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAlmacen($params, true);
				} else {
					if ($tipoUsuario == 2) { // Si es administrador
						$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionAdministrador($params, true);
					} else {
						$rsPedidos = $tblPedido->getPedidosEmpresaOrganizacionOrigen($params, true);
					}
				}
			}
		}

		$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		$xlsTitle = 'Listado de pedidos según los filtros realizados.';
		$xlsCategory = 'Listado de pedidos.';

		// Create new PHPExcel object
		$objPHPExcel = new PHPExcel();

		// Set document properties
		$objPHPExcel->getProperties()->setCreator($xlsCreador)
			->setLastModifiedBy($xlsCreador)
			->setTitle($xlsTitle)
			->setSubject($xlsTitle)
			->setDescription($xlsTitle)
			->setKeywords($xlsCategory)
			->setCategory($xlsCategory);

		$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

		// Add titutlo
		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('A1', 'Código')
			->setCellValue('B1', 'Tipo')
			->setCellValue('C1', 'Estado')
			->setCellValue('D1', 'Empresa')
			->setCellValue('E1', 'Área')
			->setCellValue('F1', 'Hecho por')
			->setCellValue('G1', 'Fecha registro')
			->setCellValue('H1', 'Hora registro')
			->setCellValue('I1', 'Semana No')
			->setCellValue('J1', 'Semana inicio')
			->setCellValue('K1', 'Semana fin')
			->setCellValue('L1', 'Aprobado por')
			->setCellValue('M1', 'Fecha aprobación')
			->setCellValue('N1', 'Hora aprobación');

		$objPHPExcel->getActiveSheet()->getStyle('A1:N1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('A1:N1')->getFont()->setName('Arial')->setSize(11);
		$objPHPExcel->getActiveSheet()->getStyle('A1:N1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);

		if (count($rsPedidos['rs']) > 0) {
			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
			$tblColaborador = new Personas_Ds_Persona();

			$rowsIni = 2;

			foreach ($rsPedidos['rs'] as $item) {
				if ($item['ped_tipo'] == 1) {
					$tipoPedido = 'Normal';
					$tipo = array('tipoId' => 1, 'tipoNombre' => 'Normal');
				} elseif ($item['ped_tipo'] == 2) {
					$tipoPedido = 'Urgencia';
					$tipo = array('tipoId' => 2, 'tipoNombre' => 'Urgencia');
				} elseif ($item['ped_tipo'] == 3) {
					$tipoPedido = 'Emergencia';
					$tipo = array('tipoId' => 3, 'tipoNombre' => 'Emergencia');
				}

				$estado = '';

				if ($item['ped_estado'] == 0) { //Registrado
					$estado = PEDIDO_ESTADO_REGISTRADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . PEDIDO_ESTADO_REGISTRADO;
				} elseif ($item['ped_estado'] == 1) { //Ingresado
					$estado = PEDIDO_ESTADO_INGRESADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . PEDIDO_ESTADO_INGRESADO;
				} elseif ($item['ped_estado'] == 2) { //Aprobado
					$estado = PEDIDO_ESTADO_APROBADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . PEDIDO_ESTADO_APROBADO;
				} elseif ($item['ped_estado'] == 3) { //En Atencion
					$estado = PEDIDO_ESTADO_ATENCION_PARCIAL;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . PEDIDO_ESTADO_ATENCION_PARCIAL;
				} elseif ($item['ped_estado'] == 4) { //Atendido
					$estado = PEDIDO_ESTADO_ATENDIDO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . PEDIDO_ESTADO_ATENDIDO;
				}

				if ($item['ped_fecha_registro'] != '' && $item['ped_hora_registro'] != '') {
					$fechaRegistro = new DateTime($item['ped_fecha_registro'] . ' ' . $item['ped_hora_registro']);

					$fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
					$horaRegistroFormat = $fechaRegistro->format('g:i:s a');
				} else {
					$fechaRegistroFormat = '';
					$horaRegistroFormat = '';
				}

				if ($item['peb_fecha_registro'] != '' && $item['peb_hora_registro'] != '') {
					$fechaAprobado = new DateTime($item['peb_fecha_registro'] . ' ' . $item['peb_hora_registro']);

					$fechaAprobadoFormat = $fechaAprobado->format('d/m/Y');
					$horaAprobadoFormat = $fechaAprobado->format('g:i:s a');
				} else {
					$fechaAprobadoFormat = '';
					$horaAprobadoFormat = '';
				}

				if ($item['pds_fecha_inicio'] != '' && $item['pds_hora_inicio'] != '') {
					$fechaSemanaInicio = new DateTime($item['pds_fecha_inicio'] . ' ' . $item['pds_hora_inicio']);

					$fechaSemanaInicioFormat = $fechaSemanaInicio->format('d/m/Y');
				} else {
					$fechaSemanaInicioFormat = '';
				}

				if ($item['pds_fecha_fin'] != '' && $item['pds_hora_fin'] != '') {
					$fechaSemanaFin = new DateTime($item['pds_fecha_fin'] . ' ' . $item['pds_hora_fin']);

					$fechaSemanaFinFormat = $fechaSemanaFin->format('d/m/Y');
				} else {
					$fechaSemanaFinFormat = '';
				}

				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValueExplicit('A' . $rowsIni, $item['ped_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('B' . $rowsIni, $tipoPedido)
					->setCellValue('C' . $rowsIni, $estado)
					->setCellValue('D' . $rowsIni, ucwords(mb_strtolower($item['emp_abreviatura'])))
					->setCellValue('E' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
					->setCellValue('F' . $rowsIni, ucwords(mb_strtolower($item['persona_creador'])))
					->setCellValue('G' . $rowsIni, $fechaRegistroFormat)
					->setCellValue('H' . $rowsIni, $horaRegistroFormat)
					->setCellValue('I' . $rowsIni, $item['pds_numero'])
					->setCellValue('J' . $rowsIni, $fechaSemanaInicioFormat)
					->setCellValue('K' . $rowsIni, $fechaSemanaFinFormat)
					->setCellValue('L' . $rowsIni, ucwords(mb_strtolower($item['persona_aprobado'])))
					->setCellValue('M' . $rowsIni, $fechaAprobadoFormat)
					->setCellValue('N' . $rowsIni, $horaAprobadoFormat);

				$objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':N' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

				$rowsIni++;

				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('B' . $rowsIni, 'Área/Persona')
					->setCellValue('C' . $rowsIni, 'Código')
					->setCellValue('D' . $rowsIni, 'Producto')
					->setCellValue('E' . $rowsIni, 'Centro costo')
					->setCellValue('F' . $rowsIni, 'U. Medida')
					->setCellValue('G' . $rowsIni, 'Cantidad')
					->setCellValue('H' . $rowsIni, 'Atendido')
					->setCellValue('I' . $rowsIni, 'Stock')
					->setCellValue('J' . $rowsIni, 'Reposición')
					->setCellValue('K' . $rowsIni, 'Descontar')
					->setCellValue('L' . $rowsIni, 'Nro. Cuotas');

				$objPHPExcel->getActiveSheet()->getStyle('B' . $rowsIni . ':L' . $rowsIni)->getFont()->setBold(true);
				$objPHPExcel->getActiveSheet()->getStyle('B' . $rowsIni . ':L' . $rowsIni)->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);

				$rowsIni++;

				$rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($item['ped_id']);

				foreach ($rsPedidoDetalle as $itemDetalle) {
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

					if ($itemDetalle['det_es_nuevo'] == 1) {
						$codigo = '---';
						$nombre = $itemDetalle['det_articulo_nombre'];
						$precio = '---';
						$medida = '---';
					} else {
						$codigo = $itemDetalle['articulo_codigo'];
						$nombre = $itemDetalle['articulo_nombre'];
						$precio = $itemDetalle['articuli_precio'];
						$medida = $itemDetalle['articulo_medida'];
					}

					if ($itemDetalle['det_descontar'] == 1) {
						$tieneDescuento = 'Si';
					} else {
						$tieneDescuento = 'No';
					}

					if ($itemDetalle['det_es_reposicion'] == 1) {
						$esReposicion = 'Si';
					} else {
						$esReposicion = 'No';
					}

					$objPHPExcel->setActiveSheetIndex(0)
						->setCellValue('B' . $rowsIni, ucwords(mb_strtolower($nombreColaborador)))
						->setCellValueExplicit('C' . $rowsIni, $codigo, PHPExcel_Cell_DataType::TYPE_STRING)
						->setCellValue('D' . $rowsIni, ucwords(mb_strtolower($nombre)))
						->setCellValue('E' . $rowsIni, $itemDetalle['det_cc_codigo'])
						->setCellValue('F' . $rowsIni, ucwords(mb_strtolower($medida)))
						->setCellValue('G' . $rowsIni, $itemDetalle['det_cantidad'])
						->setCellValue('H' . $rowsIni, $itemDetalle['det_atendido'])
						->setCellValue('I' . $rowsIni, $itemDetalle['articulo_disponible'])
						->setCellValue('J' . $rowsIni, $esReposicion)
						->setCellValue('K' . $rowsIni, $tieneDescuento)
						->setCellValue('L' . $rowsIni, $itemDetalle['det_nro_cuota']);

					$rowsIni++;
				}

				$rowsIni++;
			}
		}

		//nombre xlsx
		$fechaGeneracion = new DateTime();

		$nombreXlsx = 'listado-de-pedidos-' . $fechaGeneracion->format('U');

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

	public function verPedido()
	{
		Pedidos_Fe_Wgt_VerPedidoDetallado::render();
	}

	public function cambiarTipoPedido()
	{
		Pedidos_Fe_Wgt_CambiarTipoPedido::render();
	}

	public function actualizarTipoPedido()
	{
		header('Content-Type: application/json');

		$LP_iptMotivoPedido = $_POST['LP_iptMotivoPedido'];
		$LP_iptTipoPedido = $_POST['LP_iptTipoPedido'];
		$LP_iptIdPedido = $_POST['LP_iptIdPedido'];

		if ($LP_iptTipoPedido != 1) {
			if ($LP_iptMotivoPedido == '') {
				$error['LP_iptMotivoPedido'] = 'Ingrese el motivo';
			}
		}

		if (count($error) > 0) {
			$response = array('status' => 1, 'error' => $error);
			echo json_encode($response);
			exit();
		}

		$tblPedido = new Pedidos_Ds_Pedido();
		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

		$tblPedido->updateTipoPedido($LP_iptIdPedido, $LP_iptTipoPedido);
		//sucesos grabados dentro de la funcion updateTipoPedido

		$tblPedidoDetalle->updateTipoPedido($LP_iptIdPedido, $LP_iptTipoPedido);

		if ($LP_iptTipoPedido != 1) {
			$tblPedido->updateMotivoPedido($LP_iptIdPedido, $LP_iptMotivoPedido);
		}


		$response = array('status' => 2);
		echo json_encode($response);
		exit();
	}

	public function modificarItemPedido()
	{
		Pedidos_Fe_Wgt_ModificarItemPedido::render();
	}

	public function actualizarItemPedido() //
	{
		header('Content-Type: application/json');

		$LP_iptIdDetalle = $_POST['LP_iptIdDetalle'];
		$LP_iptNombreProductoEdit = $_POST['LP_iptNombreProductoEdit'];
		$LP_iptCantidadEdit = $_POST['LP_iptCantidadEdit'];
		$LP_iptDescontarEdit = $_POST['LP_iptDescontarEdit'];
		$LP_iptNroCuotaEdit = $_POST['LP_iptNroCuotaEdit'];
		$LP_iptIdCentroCostoEdit = $_POST['LP_iptIdCentroCostoEdit'];
		$LP_iptComentarioEdit = $_POST['LP_iptComentarioEdit'];

		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
		$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

		$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $LP_iptIdDetalle));

		if ($rsPedidoDetalle['pdd_art_id'] == 0) {
			if ($LP_iptNombreProductoEdit == '') {
				$error['LP_iptNombreProductoEdit'] = 'Ingrese el articulo';
			}
		}

		if ($LP_iptCantidadEdit == '' || $LP_iptCantidadEdit == '0') {
			$error['LP_iptCantidadEdit'] = 'Ingrese la cantidad';
		} else {
			if (!is_numeric($LP_iptCantidadEdit)) {
				$error['LP_iptCantidadEdit'] = 'Ingrese la cantidad';
			}
		}

		if ($rsPedidoDetalle['pdd_prs_id'] != 0) {
			if ($LP_iptDescontarEdit == 1) {
				if ($LP_iptNroCuotaEdit == '0') {
					$error['LP_iptNroCuotaEdit'] = 'Seleccione el nro de cuotas';
				}
			}
		}

		if (count($error) > 0) {
			$response = array('status' => 1, 'error' => $error);
			echo json_encode($response);
			exit();
		}

		if ($rsPedidoDetalle['pdd_art_id'] == 0) {
			$nombreProducto = $LP_iptNombreProductoEdit;

			$requerimiento = 1;
			$cantidadRequerimiento = $LP_iptCantidadEdit;
		} else {
			$rsProducto = $tblArticuloEmpresa->getProductoStock($rsPedidoDetalle['pdd_art_id'], $rsPedidoDetalle['pdd_emp_id_destino'], $rsPedidoDetalle['pdd_emo_id_destino']);

			$nombreProducto = '';

			if ($rsProducto['disponible'] >= $LP_iptCantidadEdit) {
				$requerimiento = 0;
				$cantidadRequerimiento = 0;
			} else {
				$requerimiento = 1;
				$cantidadRequerimiento = $LP_iptCantidadEdit - $rsProducto['disponible'];
			}
		}

		if ($rsPedidoDetalle['pdd_prs_id'] == 0) {
			$descontar = 0;
			$nroCuota = 0;
		} else {
			$descontar = $LP_iptDescontarEdit;

			if ($LP_iptDescontarEdit == 1) {
				$nroCuota = $LP_iptNroCuotaEdit;
			} else {
				$nroCuota = 0;
			}
		}

		if ($LP_iptIdCentroCostoEdit != '') {
			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($LP_iptIdCentroCostoEdit);

			if ($rsEmpresaCentroCosto === FALSE) {
				$rsEmpresaCentroCosto = array('id' => '', 'codigo' => '');
			}
		} else {
			$rsEmpresaCentroCosto = array('id' => '', 'codigo' => '');
		}

		$datosUpdate = array(
			'nombreProducto' => $nombreProducto,
			'cantidad' => $LP_iptCantidadEdit,
			'comentario' => $LP_iptComentarioEdit,
			'descontar' => $descontar,
			'nroCuota' => $nroCuota,
			'requerimiento' => $requerimiento,
			'cantidadRequerimiento' => $cantidadRequerimiento,
			'centroCostoId' => $rsEmpresaCentroCosto['id'],
			'centroCostoCodigo' => $rsEmpresaCentroCosto['codigo']
		);

		$rlPedidoDetalle = $tblPedidoDetalle->updateCantidadDescuentoCuota($LP_iptIdDetalle, $datosUpdate);

		if ($rlPedidoDetalle) {
			//ACCION ADICIONADA CUANDO LA EDICION ES DESPUES DE INGRESADO EL PEDIDO
			if ($rsPedidoDetalle['pdd_estado'] == 1 || $rsPedidoDetalle['pdd_estado'] == 2) //cuando es ingresado y/o aprobado
			{
				$tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

				//anular primero los posibles descuentos
				$tblPedidoDetallePersonaDescuento->anularListaDescuentos($rsPedidoDetalle['pdd_ped_id'], $rsPedidoDetalle['pdd_id'], $rsPedidoDetalle['pdd_prs_id']);

				//generar lista de descuentos
				$tblPedidoDetallePersonaDescuento->generarListaDescuentos($rsPedidoDetalle['pdd_ped_id'], $rsPedidoDetalle['pdd_id'], $rsPedidoDetalle['pdd_prs_id']);
			}
		}

		$response = array('status' => 2);
		echo json_encode($response);
		exit();
	}

	public function eliminarPedido()
	{
		$idPedido = $_POST['idPedido'];

		$tblPedido = new Pedidos_Ds_Pedido();

		$tblPedido->deletePedido($idPedido);
	}

	public function eliminarItemPedido()
	{
		$idPedidoDetalle = $_POST['idPedidoDetalle'];

		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

		$tblPedidoDetalle->deletePedidoDetalle($idPedidoDetalle);
		//registro de suceso dentro de la funcion: deletePedidoDetalle
	}

	public function enAprobacionPedido() // ingresarPedido
	{
		$idPedido = $_POST['idPedido'];

		if ($idPedido != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$tblPedido->actualizarEstado($idPedido, 1);
		}
	}

	public function aprobarPedido()
	{
		$idPedido = $_POST['idPedido'];

		if ($idPedido != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$tblPedido->actualizarEstado($idPedido, 2);
		}
	}

	public function enAtencionPedido() // atencionParcialPedido
	{
		$idPedido = $_POST['idPedido'];

		if ($idPedido != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$tblPedido->actualizarEstado($idPedido, 3);
		}
	}

	public function AtendidoPedido()
	{
		$idPedido = $_POST['idPedido'];

		if ($idPedido != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$tblPedido->actualizarEstado($idPedido, 4);
		}
	}

	public function verDatosAdicionales()
	{
		Pedidos_Fe_Wgt_VerDatosAdicionales::render();
	}

	//solicitud de atencion

	public function generarSolicitud()
	{
		//var_dump($_POST);exit();
		$status = 1;

		if (isset($_POST['SA_iptIdDetalle']) && $_POST['SA_iptIdDetalle'] != '' && $_POST['SA_idPedido'] != '' && $_POST['SA_iptIdColaborador'] != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$rsPedido = $tblPedido->getPedidoPorIdAtencion($_POST['SA_idPedido']);

			if ($rsPedido !== FALSE) {
				$atencion = TRUE;

				$listPedidoDetalle = array();

				if ($rsPedido['ped_estado'] == 2 || $rsPedido['ped_estado'] == 3) {
					$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
					$tblArticuloStock = new Articulos_Ds_ArticuloStock();
					$tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

					foreach ($_POST['SA_iptIdDetalle'] as $item) {
						$rsPedidoDetalle = $tblPedidoDetalle->getPedidoDetalleItemIdAtencion($item);

						if ($rsPedidoDetalle !== FALSE) {
							if ($rsPedidoDetalle['pdd_art_id'] == 0 && $rsPedidoDetalle['pdd_art_id_asignado'] > 0) {
								$idArticulo = $rsPedidoDetalle['pdd_art_id_asignado'];
							} else {
								$idArticulo = $rsPedidoDetalle['pdd_art_id'];
							}

							if ($rsPedidoDetalle['pdd_estado'] == 2 || $rsPedidoDetalle['pdd_estado'] == 3) {
								$rsArticuloStock = $tblArticuloStock->verificarStock($idArticulo, $rsPedidoDetalle['pdd_emp_id_destino'], $rsPedidoDetalle['pdd_emo_id_destino']);

								if ($rsArticuloStock !== FALSE) {
									if ($rsPedidoDetalle['pdd_es_reposicion'] == 1) {
										if ($rsPedidoDetalle['pdd_cantidad'] >= ($_POST['SA_iptCantAtencion'][$item] + $rsPedidoDetalle['pdd_cantidad_atendido'])) {
											$rsPedidoDetalle['cantidad_atender'] = $_POST['SA_iptCantAtencion'][$item];

											$rsPedidoDetalle['id_articulo_stock'] = $rsArticuloStock['ars_id'];

											$listPedidoDetalle[] = $rsPedidoDetalle;
										} else {
											$atencion = FALSE;
											$errorSolicitud = 'La cantidad que quieres atender es mayor al que se requiere';
											break;
										}
									} else {
										if ($rsArticuloStock['ars_disponible'] >= $_POST['SA_iptCantAtencion'][$item]) {
											if ($rsPedidoDetalle['pdd_cantidad'] >= ($_POST['SA_iptCantAtencion'][$item] + $rsPedidoDetalle['pdd_cantidad_atendido'])) {
												$rsPedidoDetalle['cantidad_atender'] = $_POST['SA_iptCantAtencion'][$item];

												$rsPedidoDetalle['id_articulo_stock'] = $rsArticuloStock['ars_id'];

												$listPedidoDetalle[] = $rsPedidoDetalle;
											} else {
												$atencion = FALSE;
												$errorSolicitud = 'La cantidad que quieres atender es mayor al que se requiere';
												break;
											}
										} else {
											$atencion = FALSE;
											$errorSolicitud = 'El stock disponible es menor a la cantidad que se quiere atender';
											break;
										}
									}
								} else {
									$atencion = FALSE;
									$errorSolicitud = 'No se encuentra el stock para el articulo, contáctese con el administrador del sistema';
									break;
								}
							} else {
								$atencion = FALSE;
								$errorSolicitud = 'Los items ya fueron atendidos';
								break;
							}
						} else {
							$atencion = FALSE;
							$errorSolicitud = 'No hay items disponibles para la atención';
							break;
						}
					}

					if ($atencion) {
						//registro sucesos
						global $scs;

						//registro notificacion
						global $ntf;

						$tblPedidoSolicitud = new Pedidos_Ds_PedidoSolicitud();
						$correlativo = $tblPedidoSolicitud->getCorrelativo($rsPedido['ped_emp_id_destino']);

						$fechaRegistro = new DateTime();

						$tblPeriodo = new Main_Ds_Periodo();
						$rsPeriodo = $tblPeriodo->getPeriodoActual();
						$codigoPedidoSolicitud = $rsPeriodo['prd_periodo'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT);

						$datosPedidoSolicitud = array(
							'pes_ped_id' => $rsPedido['ped_id'],
							'pes_periodo' => $rsPeriodo['prd_periodo'],
							'pes_correlativo' => (int)$correlativo + 1,
							'pes_codigo' => $codigoPedidoSolicitud,
							'pes_emp_id_origen' => $rsPedido['ped_emp_id_origen'],
							'pes_emo_id_origen' => $rsPedido['ped_emo_id_origen'],
							'pes_emp_id_destino' => $rsPedido['ped_emp_id_destino'],
							'pes_emo_id_destino' => $rsPedido['ped_emo_id_destino'],
							'pes_fecha_creacion' =>  $fechaRegistro->format('Y-m-d'),
							'pes_hora_creacion' => $fechaRegistro->format('H:i:s'),
							'pes_prs_id_colector' => $_POST['SA_iptIdColaborador'],
							'pes_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
						);

						$idPedidoSolicitud = $tblPedidoSolicitud->insert($datosPedidoSolicitud);

						if ($idPedidoSolicitud !== FALSE) {
							$tblPedidoSolicitudDetalle = new Pedidos_Ds_PedidoSolicitudDetalle();

							foreach ($listPedidoDetalle as $itemDetalle) {
								$datosPedidoSolicitudDetalle = array(
									'psd_ped_id' => $rsPedido['ped_id'],
									'psd_pes_id' => $idPedidoSolicitud,
									'psd_pdd_id' => $itemDetalle['pdd_id'],
									'psd_emp_id_origen' => $itemDetalle['pdd_emp_id_origen'],
									'psd_emo_id_origen' => $itemDetalle['pdd_emo_id_origen'],
									'psd_emp_id_destino' => $itemDetalle['pdd_emp_id_destino'],
									'psd_emo_id_destino' => $itemDetalle['pdd_emo_id_destino'],
									'psd_pdd_cantidad' => $itemDetalle['pdd_cantidad'],
									'psd_pdd_atendido' => $itemDetalle['cantidad_atender'],
									'psd_fecha_creacion' => $fechaRegistro->format('Y-m-d'),
									'psd_hora_creacion' => $fechaRegistro->format('H:i:s'),
									'psd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
								);

								$idPedidoSolicitudDetalle = $tblPedidoSolicitudDetalle->insert($datosPedidoSolicitudDetalle);

								if ($idPedidoSolicitudDetalle !== FALSE) {
									$datosPedidoSolicitudDetalle['psd_id'] = $idPedidoSolicitudDetalle;

									$scs->registrarSuceso(PROC_PEDIDO_ITEM, $itemDetalle['pdd_id'], HITO_PEDIDO_ITEM_SOLICITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosPedidoSolicitudDetalle);
								}
							}

							$datosPedidoSolicitud['pes_id'] = $idPedidoSolicitud;

							$scs->registrarSuceso(PROC_PEDIDO, $rsPedido['ped_id'], HITO_PEDIDO_SOLICITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosPedidoSolicitud);

							$status = 2;

							$nombrePdf = Pedidos_Fe_Wgt_PdfDocumentoPedidoSolicitud::render($idPedidoSolicitud);

							if ($nombrePdf !== FALSE) {
								$datos['file'] = $nombrePdf;
							}

							$datos['idSolicitud'] = $idPedidoSolicitud;
						} else {
							$status = 1;
							$error = 'No se ha procesado correctamente la solicitud del pedido';
						}
					} else {
						$status = 1;
						//$error = 'Los items elegidos para la atención no cumplen con los parámetros establecidos';
						$error = $errorSolicitud;
					}
				} else {
					$status = 1;
					$error = 'El pedido no se puede procesar por que esta en los parámetros establecidos';
				}
			} else {
				$status = 1;
				$error = 'El pedido no se puede procesar';
			}
		} else {
			$status = 1;
			$error = 'No hay datos necesarios para procesar la acción';
		}

		$response = array('status' => $status, 'error' => $error, 'datos' => $datos);
		echo json_encode($response);
		exit();
	}

	public function jsonEstados()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
		$jsonEstado[] = ['id' => '1', 'name' => 'Ingresado'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Aprobado'];
		$jsonEstado[] = ['id' => '3', 'name' => 'Atención parcial'];
		$jsonEstado[] = ['id' => '4', 'name' => 'Atendido'];

		echo json_encode($jsonEstado);
	}

	public function jsonTipoAtencion()
	{
		header('Content-Type: application/json');

		$jsonTipoAtencion[] = ['id' => 1, 'name' => 'Normal'];
		$jsonTipoAtencion[] = ['id' => 2, 'name' => 'Urgencia'];
		$jsonTipoAtencion[] = ['id' => 3, 'name' => 'Emergencia'];

		echo json_encode($jsonTipoAtencion);
	}

	public function jsonEmpresas()
	{
		header('Content-Type: application/json');

		$tblEmpresa = new Personas_Ds_PersonaEmpresa();

		$rsEmpresas = $tblEmpresa->getEmpresasEntornoTrabajoPersona();

		$jsonEmpresas = [];

		if (count($rsEmpresas) > 0) {
			foreach ($rsEmpresas as $empresa) {
				$jsonEmpresas[] = ['id' => $empresa['emp_id'], 'name' => $empresa['emp_nombre']];
			}
		}

		echo json_encode($jsonEmpresas);
	}

	// Listado por de pedidos por item
	public function listadoPedidoItems()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_pedidos']['listado_pedido_item']['filters'] = $_POST['params'];

			$params = json_decode($_POST['params']);
			//var_dump($params);
		}

		$tblPedido = new Pedidos_Ds_Pedido();
		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblPersonaPersona = new Personas_Ds_PersonaPersona();


		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
			//$rsPedidos = $tblPedido->getPedidos();
			$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionAdministrador($params);
		} else {
			if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) // administrador
			{
				$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionAdministrador($params);
			} else {
				if ($_SESSION[FE_USER_SESSION]['usu_almacen'] == 1) {
					$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionAlmacen($params);
				} else {
					$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionOrigen($params);
				}
			}
		}

		//obtengo la lista de dependientes
		$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

		$listaPersonaUsuario = array();

		if (count($rsPersonaUsuario) > 0) {
			foreach ($rsPersonaUsuario as $item) {
				$listaPersonaUsuario[] = $item['usu_id'];
			}
		}

		$listaPedido = array();

		if (count($rsPedidos['rs']) > 0) {
			foreach ($rsPedidos['rs'] as $item) {
				$tool = '<a id="tool' . $item['pdd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
                    <i class="material-icons">more_vert</i>
                  </a>
                  <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['pdd_id'] . '">';


				//$tool.= '<li class="mdl-menu__item"><a class="LP_lnkVerPedido" data-idpedido="'.$item['ped_id'].'" href="/pedidos/wsg/procesos-listado-pedido/ver-pedido"><i class="material-icons">assignment</i> <span>Ver Pedido</span></a></li>';
				$tool .= '<li class="mdl-menu__item"><a class="LP_lnkVerPedidoX" data-idpedido="' . $item['ped_id'] . '" href="#pedidos/ver-pedido/' . $item['ped_id'] . '"><i class="material-icons">assignment</i> <span>Ver Pedido</span></a></li>';


				$tool .= '</ul>';

				if ($item['pdd_es_reposicion'] == 0) {
					$reposicion = 'No';
				} else {
					$reposicion = 'Si';
				}

				if ($item['art_nombre'] == '') {
					$nombreProducto = $item['pdd_art_nombre'];
				} else {
					$nombreProducto = $item['art_nombre'];
				}

				if ($item['ped_estado'] == 0) {
					$estado = PEDIDO_ESTADO_REGISTRADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . PEDIDO_ESTADO_REGISTRADO;
				} elseif ($item['ped_estado'] == 1) {
					$estado = PEDIDO_ESTADO_INGRESADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . PEDIDO_ESTADO_INGRESADO;
				} elseif ($item['ped_estado'] == 2) {
					$estado = PEDIDO_ESTADO_APROBADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . PEDIDO_ESTADO_APROBADO;
				} elseif ($item['ped_estado'] == 3) {
					$estado = PEDIDO_ESTADO_ATENCION_PARCIAL;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . PEDIDO_ESTADO_ATENCION_PARCIAL;
				} elseif ($item['ped_estado'] == 4) {
					$estado = PEDIDO_ESTADO_ATENDIDO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . PEDIDO_ESTADO_ATENDIDO;
				}


				$listaPedido[] = array(
					'item_id' => $item['pdd_id'],
					'tool' => $tool,
					'codigo' => $item['art_codigo'],
					'nombre' => ucwords(mb_strtolower($nombreProducto)),
					'ecc_codigo' => $item['pdd_ecc_codigo'],
					'cantidad' => $item['pdd_cantidad'],
					'reposicion' => $reposicion,
					'estado' => $estado,
					'tpl_estado' => $tplEstado,
					'pedido_codigo' => $item['ped_codigo'],
					'pedido_estado' => $itemEstados[$item['ped_estado']],
					'empresa' => $item['emp_abreviatura'],
					'organizacion' => ucwords(mb_strtolower($item['emo_organizacion'])),
					'area' => ucwords(mb_strtolower($item['ema_area'])),
					'persona' => ucwords(mb_strtolower($item['persona_creador'])),
					'f_registro' => $item['pdd_fecha_registro']
				);
			}
		}

		$response = array('data' => $listaPedido, 'count' => $rsPedidos['total']);

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function descargarExcelItems()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_pedidos']['listado_pedido_item']['filters'] = $_POST['params'];

			$params = json_decode($_POST['params']);
			//var_dump($params);
		}

		$tblPedido = new Pedidos_Ds_Pedido();
		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblPersonaPersona = new Personas_Ds_PersonaPersona();


		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
			//$rsPedidos = $tblPedido->getPedidos();
			$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionAdministrador($params);
		} else {
			if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) // administrador
			{
				$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionAdministrador($params);
			} else {
				if ($_SESSION[FE_USER_SESSION]['usu_almacen'] == 1) {
					$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionAlmacen($params);
				} else {
					$rsPedidos = $tblPedido->getPedidosItemsEmpresaOrganizacionOrigen($params);
				}
			}
		}

		$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		$xlsTitle = 'Listado de items de pedidos según los filtros realizados.';
		$xlsCategory = 'Listado de items de pedidos.';

		// Create new PHPExcel object
		$objPHPExcel = new PHPExcel();

		// Set document properties
		$objPHPExcel->getProperties()->setCreator($xlsCreador)
			->setLastModifiedBy($xlsCreador)
			->setTitle($xlsTitle)
			->setSubject($xlsTitle)
			->setDescription($xlsTitle)
			->setKeywords($xlsCategory)
			->setCategory($xlsCategory);

		$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

		// Add titutlo
		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('A1', 'Código')
			->setCellValue('B1', 'Producto')
			->setCellValue('C1', 'C. costo')
			->setCellValue('D1', 'Cantidad')
			->setCellValue('E1', 'Reposición')
			->setCellValue('F1', 'Estado')
			->setCellValue('G1', 'Fecha registro')
			->setCellValue('H1', 'Hora registro')
			->setCellValue('I1', 'No. Pedido')
			->setCellValue('J1', 'Empresa')
			->setCellValue('K1', 'Área');

		$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);

		if (count($rsPedidos['rs']) > 0) {
			$rowsIni = 2;

			foreach ($rsPedidos['rs'] as $item) {
				if ($item['pdd_es_reposicion'] == 0) {
					$reposicion = 'No';
				} else {
					$reposicion = 'Si';
				}

				if ($item['art_nombre'] == '') {
					$nombreProducto = $item['pdd_art_nombre'];
				} else {
					$nombreProducto = $item['art_nombre'];
				}

				if ($item['ped_estado'] == 0) {
					$estado = PEDIDO_ESTADO_REGISTRADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . PEDIDO_ESTADO_REGISTRADO;
				} elseif ($item['ped_estado'] == 1) {
					$estado = PEDIDO_ESTADO_APROBADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-turquoise-_ext"></i> ' . PEDIDO_ESTADO_APROBADO;
				} elseif ($item['ped_estado'] == 2) {
					$estado = PEDIDO_ESTADO_ATENCION_PARCIAL;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . PEDIDO_ESTADO_ATENCION_PARCIAL;
				} elseif ($item['ped_estado'] == 3) {
					$estado = PEDIDO_ESTADO_ATENCION_PARCIAL;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . PEDIDO_ESTADO_ATENCION_PARCIAL;
				} elseif ($item['ped_estado'] == 4) {
					$estado = PEDIDO_ESTADO_ATENDIDO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . PEDIDO_ESTADO_ATENDIDO;
				}

				if ($item['pdd_fecha_registro'] != '' && $item['pdd_hora_registro'] != '') {
					$fechaRegistro = new DateTime($item['pdd_fecha_registro'] . ' ' . $item['pdd_hora_registro']);

					$fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
					$horaRegistroFormat = $fechaRegistro->format('g:i:s a');
				} else {
					$fechaRegistroFormat = '';
					$horaRegistroFormat = '';
				}


				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValueExplicit('A' . $rowsIni, $item['art_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('B' . $rowsIni, $nombreProducto)
					->setCellValue('C' . $rowsIni, $item['pdd_ecc_codigo'])
					->setCellValue('D' . $rowsIni, $item['pdd_cantidad'])
					->setCellValue('E' . $rowsIni, $reposicion)
					->setCellValue('F' . $rowsIni, $estado)
					->setCellValue('G' . $rowsIni, $fechaRegistroFormat)
					->setCellValue('H' . $rowsIni, $horaRegistroFormat)
					->setCellValue('I' . $rowsIni, $item['ped_codigo'])
					->setCellValue('J' . $rowsIni, $item['emp_abreviatura'])
					->setCellValue('K' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])));

				//$objPHPExcel->getActiveSheet()->getStyle('A'.$rowsIni.':K'.$rowsIni)->getFont()->setName('Arial')->setSize(11);

				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

				$rowsIni++;

				/*$listaPedido[] = array('item_id' => $item['pdd_id'],
                                 'tool' => $tool,
                                 'codigo' => $item['art_codigo'],
                                 'nombre' => ucwords(mb_strtolower($nombreProducto)),
                                 'ecc_codigo' => $item['pdd_ecc_codigo'],
                                 'cantidad' => $item['pdd_cantidad'],
                                 'reposicion' => $reposicion,
                                 'estado' => $estado,
                                 'tpl_estado' => $tplEstado,
                                 'pedido_codigo' => $item['ped_codigo'],
                                 'pedido_estado' => $itemEstados[$item['ped_estado']],
                                 //'empresa' => ucwords(mb_strtolower($item['emp_nombre'])),
                                 'empresa' => $item['emp_abreviatura'],
                                 'organizacion' => ucwords(mb_strtolower($item['emo_organizacion'])),
                                 'area' => ucwords(mb_strtolower($item['ema_area'])),
                                 'persona' => ucwords(mb_strtolower($item['persona_creador'])),
                                 'f_registro' => $item['pdd_fecha_registro']
                                 );*/
			}
		}

		//nombre xlsx
		$fechaGeneracion = new DateTime();

		$nombreXlsx = 'listado-de-items-de-pedidos-' . $fechaGeneracion->format('U');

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
	
	public function asignarCodigoPedido()
	{
		header('Content-Type: application/json');
		
		$tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();
		$rsRequerimintoDetallePedidoDetalle = $tblRequerimientoDetallePedidoDetalle->getRow(['rdp_pdd_id' => $_POST['idpedido']]);
		
		if($rsRequerimintoDetallePedidoDetalle){
			
			echo json_encode(['status' => 2, 'data' => $rsRequerimintoDetallePedidoDetalle]);
			
		}else{
			echo json_encode(['status' => 1, 'error' => 'Mensaje de error']);
		}
		
	}
}
