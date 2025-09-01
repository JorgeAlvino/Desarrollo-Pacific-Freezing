<?php
	/* Class que agrupa procesos */

	class Personas_Fe_Svc_ProcesosAsignarDependientes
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

		public function obtenerFichaPersona()
		{
			Personas_Fe_Wgt_ObtenerFichaPersona::render();
		}

		public function guardarAsingancionDependencia()
		{
			if($_POST['AD_idPersona'] == '')
			{
				$error['AD:ídërsona'] = 'No esta deinido el colaborador';
			}

			if($_POST['AD_idPersonaDependiente'] == '')
			{	
				$error['AD_idPersonaDependiente'] = 'No esta asignado el dependiente';
			}

			if(count($_POST['AD_idModulos']) <= 0)
			{
				$error['AD_idModulos'] = 'No estan asignando los modulos';
			}

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			foreach($_POST['AD_idModulos'] as $modulo)
			{
				$respuesta = $tblPersonaPersona->existeDependencia($_POST['AD_idPersona'], $_POST['AD_idPersonaDependiente'], $modulo);

				if($respuesta )
				{
					$error['AD_idModulos'] = 'Ya exíste la dependencia con el colaborador';
				}
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'msj_error' => implode('|', $error)];

				echo json_encode($response);

				exit();
			}

			foreach($_POST['AD_idModulos'] as $modulo)
			{
				$datos = array('id_sup' => $_POST['AD_idPersona'],
												'id_dep' => $_POST['AD_idPersonaDependiente'],
												'id_mod' => $modulo);
			
				$idDependencia = $tblPersonaPersona->insertarDependencia($datos);

			}
			
			$response = array('status' => 2, 'html' => $htmlFichaItemDependiente);
			echo json_encode($response);
			exit();

		}

		public function eliminarDependencia()
		{
			if($_POST['idDependencia'] != '')
			{
				$tblPersonaPersona = new Personas_Ds_PersonaPersona();

				$respuesta = $tblPersonaPersona->eliminarPersonaPersona($_POST['idDependencia']);

				if($respuesta)
				{
					$response = array('status' => 2);
					echo json_encode($response);
					exit();
				}
			}

			$response = array('status' => 1);
			echo json_encode($response);
			exit();
		}

		public function listaModulosAsignados()
		{
			Personas_Fe_Wgt_ObtenerListaModulosAsignados::render();
		}

		public function eliminarDependenciaModulo()
		{
			header('Content-Type: application/json');

			$idDependencia = $_POST['idDependencia'];
			$idDependenciaModulo = $_POST['idDependenciaModulo'];

			$status = 1;
			$subStatus = 1;

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();

			$respuestaDelete = $tblPersonaPersonaModulo->delete('ppm_id = ' . $idDependenciaModulo);

			if($respuestaDelete !== FALSE)
			{
				$status = 2;
			}

			$rsPersonaPersonaModulo = $tblPersonaPersonaModulo->getAll(['ppm_php_id' => $idDependencia]);

			if(count($rsPersonaPersonaModulo) == 0)
			{
				$respuestaDelete = $tblPersonaPersona->delete('php_id = '. $idDependencia);

				if($respuestaDelete !== FALSE)
				{
					$subStatus = 2;
				}
			}

			$response = ['status' => $status, 'sub_status' => $subStatus];
			echo json_encode($response);
			exit();
		}
	}