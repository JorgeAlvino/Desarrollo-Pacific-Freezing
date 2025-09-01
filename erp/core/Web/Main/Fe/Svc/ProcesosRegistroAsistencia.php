<?php

class Main_Fe_Svc_ProcesosRegistroAsistencia
{
	public function obtenerContenidoAsistencia()
	{
		Main_Fe_Wgt_ContenidoRegistroAsistencia::render();
	}

	public function registrarAsistencia()
	{
    header('Content-Type: application/json');

		$status = 1;

		if($_POST['RA_iptTipoAsistencia'] == '')
		{
			$error['errorGeneral'] = 'Dato no definido';
		}

		if($_POST['RA_iptJustificacion'] == '')
		{
			$error['RA_iptJustificacion'] = 'Ingrese su justificación';
		}

		if(count($error) > 0)
		{	
			$response = array('status' => $status, 'error' => $error);
    	echo json_encode($response);
    	exit();
		}

		$tblPersona = new Personas_Ds_Persona();

		$rsPersona = $tblPersona->getPersonaIdToDni($_SESSION[FE_USER_SESSION]['usu_prs_id'], 2);

		if($rsPersona['persona_estado'] == 1) //activo
		{
			if($_POST['RA_iptTipoAsistencia'] == 1) //cuando es entrada
			{
				if($rsPersona['persona_ingreso'] == 0)
				{
					$rsPersona['persona_forma'] = 1;

					$rsPersona['persona_justificacion'] = $_POST['RA_iptJustificacion'];
					
					$tblPersonaAsistencia = new Personas_Ds_PersonaAsistencia();

					$idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona);

					if($idAsistencia !== FALSE)
					{
						$status = 2;
						$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
					}
					else
					{
						$error['errorGeneral'] = 'No se ha podido registrar su acceso';
					}
				}
				else
				{
					$error['errorGeneral'] = 'Ya tienes un registro de INGRESO';
				}
			}
			else //cuando es salida
			{
				$tblPersonaTarjetaAsistencia = new Personas_Ds_PersonaTarjetaAsistencia();

				$datosConsulta = ['pta_prs_doi_numero' => $rsPersona['persona_dni']];

				$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

				if($rsPersonaTarjetaAsistencia !== FALSE)
				{
					if($rsPersona['persona_ingreso'] == 1)
					{

						$rsPersona['persona_forma'] = 1;

						$rsPersona['persona_justificacion'] = $_POST['RA_iptJustificacion'];

						$tblPersonaAsistencia = new Personas_Ds_PersonaAsistencia();

						$idAsistencia = $tblPersonaAsistencia->registrarSalidaAsistencia($rsPersona, $rsPersonaTarjetaAsistencia);

						if($idAsistencia !== FALSE)
						{
							$status = 2;
						}
						else
						{
							$error['errorGeneral'] = 'Ha ocurrido un error de registro, intentelo nuevamente';
						}
					}
					else
					{
						$error['errorGeneral'] = 'No registrado como INGRESADO';
					}
				}
				else
				{
					$error['errorGeneral'] = 'No existe un registro de INGRESO.';
				}
			}
		}
		else
		{
			$error['errorGeneral'] = 'No puedes registrar tu asistencia, Consultar con Recursos Humanos';
		}

		$response = array('status' => $status, 'error' => $error, 'rs' => $rsPersona);
    echo json_encode($response);
   	exit();
	}
}