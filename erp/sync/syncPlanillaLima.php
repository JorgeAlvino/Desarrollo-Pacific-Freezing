<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_lima.php');

//regCronLog('Inició', 'syncPlanillaPaitaEmpleados');

$rsSqlPersonas = mainGetAll('_MAIN_FETCH_ALL', 'SCIRERH', 'Personal');

$idDbOrigen = 1; // DB paita empleados
$idLocalidad = 1; // ID LOCALIDAD LIMA

//Desde DB MSSQL
$arrayEstado = array(
	'01' => 1, //01: ACTIVO
	'02' => 2, //02: BAJA
	'99' => 3,
);

//Desde DB MSSQL
$arraySituacion = array(
	'00' => 0, //00: En prueba
	'01' => 1, //01: Situacion 1
	'09' => 2, //09: IMPRIMIR
	'11' => 3, //11: ACTIVO O SUBSIDIADO
);

$arrayEmpresas = array('01' => 20, '07' => 19);

if (count($rsSqlPersonas) > 0) {
	$tblEmpresa = new  Empresas_Ds_Empresa();
	$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
	$tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
	$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
	$tblLocalidad = new Main_Ds_Localidad();
	$tblPersona = new Personas_Ds_Persona();
	$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
	$tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

	foreach ($rsSqlPersonas as $itemPersona) {
		if ($itemPersona['Compania_Id'] == '01' or $itemPersona['Compania_Id'] == '07') {
			$rsPersona = $tblPersona->getRow(array('prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));

			if ($rsPersona !== FALSE) {
				echo $rsPersona['prs_nombres'] . "\n\r";
				$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
				$rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));

				$rsPersonaLocalidad = $tblPersonaLocalidad->getRow(array('prl_prs_id' => $rsPersona['prs_id'], 'prl_loc_id' => $idLocalidad));

				if ($rsPersonaLocalidad !== FALSE) {
					$datosPersonaLocalidadUpdate = array(
						'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
						'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]
					);

					$tblPersonaLocalidad->update($datosPersonaLocalidadUpdate, array('conditions' => 'prl_id = ?', 'bind' => array($rsPersonaLocalidad['prl_id'])));
				} else {
					$datosPersonaLocalidadInsert = array(
						'prl_prs_id'	=> $rsPersona['prs_id'],
						'prl_loc_id'	=> $idLocalidad, // ID LOCALIDAD PAITA
						'prl_estado'	=> $arrayEstado[trim($itemPersona['Estado_Id'])],
						'prl_situacion'	=> $arraySituacion[trim($itemPersona['Situacion_Id'])],
						'prl_db_origen'	=> $idDbOrigen,
					);

					$tblPersonaLocalidad->insert($datosPersonaLocalidadInsert);
				}

				$datosConsulta = array(
					'phe_prs_id'	=> $rsPersona['prs_id'],
					'phe_emp_id'	=> $rsEmpresa['emp_id'],
					'phe_principal'	=> 1,
				);

				$datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);
				var_dump($datoRespuesta);
				if ($datoRespuesta !== FALSE) {
					$datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

					$tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
				}
			}
		}
	}
}

//regCronLog('Finalizó', 'syncPlanillaPaitaEmpleados');