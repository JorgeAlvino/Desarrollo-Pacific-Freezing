<?php
	/* Class que agrupa procesos de orden de atencion llamada es /usuarios/wsg/procesos-nuevo-usuario/funcion */

	class Usuarios_Fe_Svc_ProcesosNuevoUsuario
	{
		public function obtenerFichaPersona()
		{
			Usuarios_Fe_Wgt_ObtenerFichaPersona::render();
		}

		public  function guardarUsuario()
		{
			
			$tblUsuario = new Usuarios_Ds_Usuario();

			$idPersona = $_POST['NU_iptIdPersona'];
			$usuario = $_POST['NU_iptUsuario'];
			$password = $_POST['NU_iptPassword'];

			if($idPersona == '')
			{
				$error['NU_iptNombrePersona'] = 'Seleccione una persona';				
			}
			else
			{
				if($tblUsuario->usuarioPersonaExiste($idPersona))
				{
					$error['NU_iptNombrePersona'] = 'La persona ya tiene usuario registrado';
				}
			}
			if($usuario == '')
			{
				$error['NU_iptUsuario'] = 'Ingrese el usuario';
			}
			else
			{
				if($tblUsuario->usuarioExiste($usuario))
				{
					$error['NU_iptUsuario'] = 'El usuario ya existe';
				}
			}
			if($password == '')
			{
				$error['NU_iptPassword'] = 'Ingrese el password';
			}

			if(is_array($_POST['NF_iptNodoEmpresa']) && count($_POST['NF_iptNodoEmpresa']) > 0)
			{
				foreach ($_POST['NF_iptNodoEmpresa'] as $value)
				{
					if(!is_array($_POST['NF_iptNodoOrganizacion'][$value]))
					{
						$error['NU_iptNodos'] = 'Tiene que seleccionar por lo menos algún almacén';
					}
				}
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$datosUsuario = array('idPersona' => $idPersona,
														'usuario' => $usuario,
														'password' => $password);

			$idUsuario = $tblUsuario->insertUsuario($datosUsuario);
			
			if($idUsuario !== FALSE)
			{
				if(is_array($_POST['NF_iptNodoEmpresa']) && count($_POST['NF_iptNodoEmpresa']) > 0)
				{
					$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
					$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
					
					foreach ($_POST['NF_iptNodoEmpresa'] as $eVal)
					{
						$datosPersonaEmpresa = array('idPersona' => $idPersona,
																				 'idEmpresa' => $eVal);

						$tblPersonaEmpresa->insertarSecundario($datosPersonaEmpresa);
						
						if(is_array($_POST['NF_iptNodoOrganizacion'][$eVal]) && count($_POST['NF_iptNodoOrganizacion'][$eVal]) > 0)
						{
							foreach ($_POST['NF_iptNodoOrganizacion'][$eVal] as $oVal)
							{
								$datosPersonaEmpresaOrganizacion = array('idPersona' => $idPersona,
																										     'idEmpresa' => $eVal,
																										     'idOrganizacion' => $oVal);
								
								$tblPersonaEmpresaOrganizacion->insertarSecundario($datosPersonaEmpresaOrganizacion);
							}
						}
					}
				}
			}

			$response = array('status' => 2);

			echo json_encode($response);

			exit();
		}
	}					