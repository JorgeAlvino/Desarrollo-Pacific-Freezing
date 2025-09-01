<?php
	/* Class que agrupa procesos */

	class Usuarios_Fe_Svc_ProcesosPerfil
	{
		public function listadoPerfil()
		{
			$callback = $_GET['callback'];

			$tblPerfil = new Usuarios_Ds_Perfil();

			$rsPerfiles = $tblPerfil->getListaPerfiles();

			$listadoPerfiles = array();

			if($rsPerfiles !== FALSE)
			{
				foreach ($rsPerfiles as $item)
				{
					$tool = '<a id="tool'.$item['prf_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['prf_id'].'">';

						$tool.= '<li class="mdl-menu__item"><a class="LF_lnkEditarPerfil" data-idperfil="'.$item['prf_id'].'" href="#usuarios/modificar-perfil/'.$item['prf_id'].'"><i class="material-icons">mode_edit</i> <span>Modificar</span></a></li>';

						$estado = '';

						if($item['prf_estado'] == 0)
						{
							$estado = 'Registrado';
							$tool.= '<li class="mdl-menu__item"><a class="LF_lnkActivarPerfil" data-idperfil="'.$item['prf_id'].'" href="/usuarios/wsg/procesos-perfil/activar-perfil"><i class="material-icons">check</i> <span>Activar</span></a></li>';	
						}
						elseif($item['prf_estado'] == 1)
						{
							$estado = 'Activo';
							$tool.= '<li class="mdl-menu__item"><a class="LF_lnkBloquearPerfil" data-idperfil="'.$item['prf_id'].'" href="/usuarios/wsg/procesos-perfil/bloquear-perfil"><i class="material-icons">block</i> <span>Bloquear</span></a></li>';
						}
						elseif($item['prf_estado'] == 2)
						{

							$estado = 'Bloqueado';
							$tool.= '<li class="mdl-menu__item"><a class="LF_lnkActivarPerfil" data-idperfil="'.$item['prf_id'].'" href="/usuarios/wsg/procesos-perfil/activar-perfil"><i class="material-icons">check</i> <span>Activar</span></a></li>';	
						}

						$tool.= '</ul>';

						$fechaRegistro = new DateTime($item['prf_fecha_registro'] . ' ' . $item['prf_hora_registro']);

						$listadoUsuarios[] = array('id_perfil' => $item['prf_id'],
																			 'tool' => $tool,
																			 'perfil' => $item['prf_nombre'],
																			 'f_registro' => $fechaRegistro->format('d/m/Y'),
																			 'h_registro' => $fechaRegistro->format('G:i A'),
																			 'estado' => $estado
																			);
				}
			}

			$response = arraY('data' => $listadoUsuarios);

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function activarPerfil()
		{
			$tblPerfil = new Usuarios_Ds_Perfil();

			$tblPerfil->actualizarEstado($_POST['idPerfil'], 1);
		}

		public function bloquearPerfil()
		{
			$tblPerfil = new Usuarios_Ds_Perfil();

			$tblPerfil->actualizarEstado($_POST['idPerfil'], 2);
		}

		public function guardarPerfil()
		{
			if($_POST['NF_iptNombrePerfil'] == '')
			{
				$error['NF_iptNombrePerfil'] = 'ingrese el nombre del perfil';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$datosPerfil = array('nombre' => $_POST['NF_iptNombrePerfil'],
													 'descripcion' => $_POST['NF_iptDescripcion']);

			$tblPerfil = new Usuarios_Ds_Perfil();

			$idPerfil = $tblPerfil->nuevoPerfil($datosPerfil);

			if($idPerfil !== FALSE)
			{
				if(is_array($_POST['NF_iptNodoMdulo']) && count($_POST['NF_iptNodoMdulo']) > 0)
				{
					$tblPerfilModulo = new Usuarios_Ds_PerfilModulo();

					foreach ($_POST['NF_iptNodoMdulo'] as $item)
					{
						$datosPerfilModulo = array('modulo' => $item,
																			 'perfil' => $idPerfil);

						$tblPerfilModulo->nuevoPerfilModulo($datosPerfilModulo);					
					}
				}
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		public function actualizarPerfil()
		{
			if($_POST['NF_iptNombrePerfil'] == '')
			{
				$error['NF_iptNombrePerfil'] = 'ingrese el nombre del perfil';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$datosPerfil = array('nombre' => $_POST['NF_iptNombrePerfil'],
													 'descripcion' => $_POST['NF_iptDescripcion']);

			$idPerfil = $_POST['NF_iptIdPerfil'];

			$tblPerfil = new Usuarios_Ds_Perfil();

			$tblPerfil->actualizarPerfil($idPerfil, $datosPerfil);

			if(is_array($_POST['NF_iptNodoMdulo']) && count($_POST['NF_iptNodoMdulo']) > 0)
			{
				$tblPerfilModulo = new Usuarios_Ds_PerfilModulo();

				$tblPerfilModulo->eliminarPerfilModuloPorIdPerfil($idPerfil);

				foreach ($_POST['NF_iptNodoMdulo'] as $item)
				{
					$datosPerfilModulo = array('modulo' => $item,
																			 'perfil' => $idPerfil);

					$tblPerfilModulo->nuevoPerfilModulo($datosPerfilModulo);					
				}
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}
	}