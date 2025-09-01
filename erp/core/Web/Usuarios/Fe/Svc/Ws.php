<?php
	class Usuarios_Fe_Svc_Ws
	{
		public function listaPersonas()
		{
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];

			$valor = $_GET['valor'];
			
			if(strlen($valor) >= 3)
			{
				$tblPersona = new Personas_Ds_Persona();

				//$rsProductos = $tblProductos->getProductosStock(array($campo => $valor), $idEmpresa, $idEmpresaOrganizacion);
				$rsPersonas = $tblPersona->getPersonas($valor);

				echo $callback . '(' .json_encode($rsPersonas) . ')';
			}
			else
			{
				echo $callback . '('.json_encode(array()) . ')';
			}
		}

		public function asignarPermisos()
		{	
			if($_POST['AP_iptIdUsuario'] != '')
			{
				$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
				
				$rsUsuarioModulos = $tblUsuarioModulo->getAll(['uhm_usu_id' => $_POST['AP_iptIdUsuario']]);

				if(count($rsUsuarioModulos) > 0)
				{
					$tblUsuarioModulo->eliminarUsuarioModuloPorIdUsuario($_POST['AP_iptIdUsuario']);					
				}

				if(is_array($_POST['NF_iptNodoMdulo']) && count($_POST['NF_iptNodoMdulo']) > 0)
				{
					foreach ($_POST['NF_iptNodoMdulo'] as $item)
					{
						$estado = 1;
						$tipo = 1;
						$localidad = '';
						$comportamiento = '';

						if(count($rsUsuarioModulos) > 0)
						{
							foreach ($rsUsuarioModulos as $itemUsuarioModulo)
							{
								if($itemUsuarioModulo['uhm_usu_id'] == $_POST['AP_iptIdUsuario'] && $itemUsuarioModulo['uhm_mod_id'] == $item)
								{
									$estado = $itemUsuarioModulo['uhm_estado'];
									$tipo = $itemUsuarioModulo['uhm_tipo'];
									$localidad = $itemUsuarioModulo['uhm_ids_localidad'];
									$comportamiento = $itemUsuarioModulo['uhm_comportamiento'];

									break;
								}
							}
						}

						$datosUsuarioModulo = array('modulo' => $item,
																				'usuario' => $_POST['AP_iptIdUsuario'],																				
																				'estado' => $estado,
																				'tipo' => $tipo,
																				'localidad' => $localidad,
																				'comportamiento' => $comportamiento);

						$tblUsuarioModulo->nuevoUsuarioModulo($datosUsuarioModulo);					
					}
				}
				
				if( $_POST['NF_iptNodoFormatear'] == "" )
				{
					$_POST['NF_iptNodoFormatear'] = 0;
				}
				
				if( $_POST['NF_iptNodoDeshacerRetencion'] == "" )
				{
					$_POST['NF_iptNodoDeshacerRetencion'] = 0;
				}
				
				if( $_POST['NF_iptNodoDeshacerDetraccion'] == "" )
				{
					$_POST['NF_iptNodoDeshacerDetraccion'] = 0;
				}
				
				if( $_POST['NF_iptNodoRetroceder'] == "" )
				{
					$_POST['NF_iptNodoRetroceder'] = 0;
				}
				
				$data= '{ "formatear": '.$_POST['NF_iptNodoFormatear'].', "deshacerRetencion":  '.$_POST['NF_iptNodoDeshacerRetencion'].', "deshacerDetraccion": '.$_POST['NF_iptNodoDeshacerDetraccion'].', "retroceder": '.$_POST['NF_iptNodoRetroceder'].' }';
					
				R::update(TBL_USUARIO, ['usu_permisos' => $data], 'usu_id',$_POST['AP_iptIdUsuario']);
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}
	}