<?php
	class Personas_Fe_Svc_Ws
	{
		public function GuardarPersonaXX()
		{
			$tblPersona = new Personas_Ds_Persona();
			
			if($_POST['NP_iptNombre'] == '')
			{
				$error['NP_iptNombre'] = 'Ingrese el nombre';
			}

			if($_POST['NP_iptApellidoPaterno'] == '')
			{
				$error['NP_iptApellidoPaterno'] = 'Ingrese el apellido paterno';
			}

			if($_POST['NP_iptTipoDocumento'] == '0')
			{
				$error['NP_iptTipoDocumento'] = 'Seleccione el tipo';
			}

			if($_POST['NP_iptNroDocumento'] == '')
			{
				$error['NP_iptNroDocumento'] = 'Ingrese nro documento';
			}
			else
			{
				if(!isset($_POST['NP_iptIdPersona']))
				{
					if($tblPersona->existeDni($_POST['NP_iptNroDocumento']))
					{
						$error['NP_iptNroDocumento'] = 'Nro ya registrado';
					}
				}
			}

			if($_POST['NP_iptFechaNacimiento'] == '')
			{
				$error['NP_iptFechaNacimiento'] = 'Ingrese la fecha nacimiento';
			}

			if($_POST['NP_iptGenero'] == '')
			{
				$error['NP_iptGenero'] = 'Seleccione el genero';
			}

			if($_POST['NP_iptEstadoCivil'] == '0')
			{
				$error['NP_iptEstadoCivil'] = 'Seleccione el estado civil';
			}

			if($_POST['NP_iptEmpresa'] != '' && $_POST['NP_iptEmpresa'] != '0')
			{
				$siDatosEmpresa = TRUE;

				if($_POST['NP_iptEmpresaArea'] == '' || $_POST['NP_iptEmpresaArea'] == '0')
				{
					$error['NP_iptEmpresaArea'] = 'Seleccione el área';
				}

				if($_POST['NP_iptEmpresaCargo'] == '' || $_POST['NP_iptEmpresaCargo'] == '0')
				{
					$error['NP_iptEmpresaCargo'] = 'Seleccione el cargo';
				}
			}
			

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
			//$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

			if(isset($_POST['NP_iptIdPersona']) && $_POST['NP_iptIdPersona'] != '') //actualizar
			{
				$tblPersona->actualizar($_POST);

				if(isset($_POST['NP_iptIdPersonaEmpresa']) && $_POST['NP_iptIdPersonaEmpresa'] != '')
				{
					$tblPersonaEmpresa->actualizar($_POST);

					//DEPRECATED
					/*if(isset($_POST['NP_iptIdPersonaEmpresaOrganizacion']) && $_POST['NP_iptIdPersonaEmpresaOrganizacion'] != '')
					{
						$tblPersonaEmpresaOrganizacion->actualizar($_POST);
					}
					else
					{
						$tblPersonaEmpresaOrganizacion->insertar($_POST);
					}*/
				}
				else
				{
					if($siDatosEmpresa)
					{
						$tblPersonaEmpresa->insertar($_POST);
					}
				}
			}
			else //insertar
			{
				$idPersona = $tblPersona->insertar($_POST);

				if($idPersona !== FALSE && $siDatosEmpresa)
				{

					$_POST['NP_iptIdPersona'] = $idPersona;

					$tblPersonaEmpresa->insertar($_POST);

					//$tblPersonaEmpresaOrganizacion->insertar($_POST);
				}
			}



			

			$response = array('status' => 2);

			echo json_encode($response);
			
		}

		public function getListaOptionsEmpresaOrganizaciones()
		{
			Personas_Fe_Wgt_ListaOptionsEmpresaOrganizaciones::render();
		}
	}