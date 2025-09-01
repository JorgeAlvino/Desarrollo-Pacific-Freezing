#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_paita.php');

regCronLog('Inició', 'syncPlanillaPaitaObreros');

$rsSqlIdsPersonal = mainGetAll('_MAIN_FETCH_ALL', '_PIVOT', 'SCIRERH_2016_Personal');

if(count($rsSqlIdsPersonal) > 0)
{
	$arrayIds = array();

	foreach($rsSqlIdsPersonal as $item)
	{
		$arrayIds[] = $item['Personal_id'];
	}

	$listaIds = stripcslashes(addslashes("''" . implode("'', ''", $arrayIds) . "''"));
	
	$rsSqlPersonas = getWhereIn('_GET_WHERE_IN', 'SCIRERH_2016', 'Personal', 'Personal_Id', $listaIds);

	$arrayEmpresas = array('01' => 20, '04' => 19, '09' => 31, '20' => 31);

	if(count($rsSqlPersonas) > 0)
	{
		$tblPersona = new Personas_Ds_Persona();
		$tblEmpresa = new  Empresas_Ds_Empresa();
		$tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
		$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
		$tblLocalidad = new Main_Ds_Localidad();
		$tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

		foreach ($rsSqlPersonas as $itemPersona)
		{
			// DB alvisoft ----> DB webApp

			//01 - PACIFIC FREEZING COMPANY SAC      -> 20 PACIFIC FREEZING COMPANY SAC
			//04 - MAI SHI GROUP SAC                 -> 19 MAI SHI GROUP SAC
			//09 - PACIFIC SEAWORK 									 -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C
			//20 - PROVEEDORA DE SERVICIOS WAKA SAC  -> 31 PROVEEDORA DE SERVICIOS WAKA S.A.C
			
			//if($itemPersona['Personal_Id'] == '070532'){var_dump($itemPersona);}
			
			if(trim($itemPersona['Compania_Id']) == '01' || trim($itemPersona['Compania_Id']) == '04' || trim($itemPersona['Compania_Id']) == '09' || trim($itemPersona['Compania_Id']) == '20') // IDs de las compañias activas del sistema Alvisoft
			{
				if($itemPersona['Tipo_Trabajador_Id'] == '20') // asignado al tipo de trabajador OBRERO
				{
					$idDbOrigen = 2; // DB paita obreros
					$idLocalidad = 2;// ID LOCALIDAD PAITA
					$arrayGenero = array('01' => 1, '02' => 2);
					$arrayEstadoCivil = array('01' => 1, '02' => 2, '03' => 3, '04' => 4, '05' => 5);
					$arrayTipoDocumento = array('01' => 1, '04' => 4);
					$arrayEstado = array('01' => 1, '02' => 2, '99' => 3); // desde DB MSSQL 01: ACTIVO ; 02: BAJA
					$arraySituacion = array('00' => 0, '01' => 1, '09' => 2, '11' => 3); //desde DB MSSQL 00: En prueba ; 01: Situacion 1 ; 09: IMPRIMIR ; 11: ACTIVO O SUBSIDIADO

					$rsPersona = $tblPersona->getRow(array('prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])], 'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc']))));
					$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $arrayEmpresas[trim($itemPersona['Compania_Id'])]));
					$rsEmpresaCargo = $tblEmpresaCargo->getRow(array('emc_codigo' => trim($itemPersona['Cargo_Id'])));
					$rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_codigo' => trim($itemPersona['Area_Id'])));
					$rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(array('etr_codigo' => trim($itemPersona['Tipo_Trabajador_Id'])));
					
					if($rsPersona !== FALSE)
					{
						$fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
					
						$datosUpdatePersona = array('prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
																				'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
																				'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
																				'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
																				'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
																				'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
																				//'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																				);

						$tblPersona->update($datosUpdatePersona, ['conditions' => 'prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);
						
						$rsPersonaLocalidad = $tblPersonaLocalidad->getRow(array('prl_prs_id' => $rsPersona['prs_id'], 'prl_loc_id' => $idLocalidad));

						if($rsPersonaLocalidad !== FALSE)
						{
							$datosPersonaLocalidadUpdate = array('prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																						 			 'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])]);

							$tblPersonaLocalidad->update($datosPersonaLocalidadUpdate, array('conditions' => 'prl_id = ?', 'bind' => array($rsPersonaLocalidad['prl_id'])));
						}
						else
						{
							$datosPersonaLocalidadInsert = array('prl_prs_id' => $rsPersona['prs_id'],
																									 'prl_loc_id' => $idLocalidad, // ID LOCALIDAD PAITA
																									 'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																									 'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
																									 'prl_db_origen' => $idDbOrigen);
									
							$tblPersonaLocalidad->insert($datosPersonaLocalidadInsert);
						}

						$datosConsulta = array('phe_prs_id' => $rsPersona['prs_id'],
																	 'phe_emp_id' => $rsEmpresa['emp_id']);

						$datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

						if($datoRespuesta === FALSE)
						{
							$datosConsulta = array('phe_prs_id' => $rsPersona['prs_id'],
																		 'phe_principal' => 1);

							$datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

							if($datoRespuesta === FALSE)
							{
								$datosPersonaEmpresa = array('phe_prs_id' => $rsPersona['prs_id'],
																					 	 'phe_emp_id' => $rsEmpresa['emp_id'],
																					   'phe_ema_id' => $rsEmpresaArea['ema_id'],
																					   'phe_emc_id' => $rsEmpresaCargo['emc_id'],
																					   'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
																					   'phe_estado' => 1,
																					   'phe_principal' => 1
																					  );
							}
							else
							{
								$datosPersonaEmpresa = array('phe_prs_id' => $rsPersona['prs_id'],
																					 	 'phe_emp_id' => $rsEmpresa['emp_id'],
																					   'phe_ema_id' => $rsEmpresaArea['ema_id'],
																					   'phe_emc_id' => $rsEmpresaCargo['emc_id'],
																					   'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
																					   'phe_estado' => 1
																					  );
							}							

							$tblPersonaEmpresa->insert($datosPersonaEmpresa);

							$tblLog->setLog('Sync','syncPlanillaPaitaObreros',$datosPersonaEmpresa);
						}
						else
						{
							$datosConsulta = array('phe_prs_id' => $rsPersona['prs_id'],
																	   'phe_emp_id' => $rsEmpresa['emp_id'],
																	   'phe_principal' => 1);
									
							$datoRespuesta = $tblPersonaEmpresa->getRow($datosConsulta);

							if($datoRespuesta !== FALSE)
							{
								$datosUpdatePersonaEmpresa = array('phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id']);

								$tblPersonaEmpresa->update($datosUpdatePersonaEmpresa, array('conditions' => 'phe_id = ?', 'bind' => array($datoRespuesta['phe_id'])));
							}
						}
					}
					else
					{
						$fechaNacimiento = new DateTime(trim($itemPersona['Fecha_Nacimiento']));
						$fechaRegistro = new DateTime();

						$codigoUnico = $tblPersona->generarCodigoUnicoPersona();

						$datosPersona = array('prs_codigo' => trim($itemPersona['Personal_Id']),
																	'prs_nombres' => trim(bmgIsoToUtf($itemPersona['Nombres'])),
																	'prs_apellido_paterno' => trim(bmgIsoToUtf($itemPersona['Apellido_Paterno'])),
																	'prs_apellido_materno' => trim(bmgIsoToUtf($itemPersona['Apellido_Materno'])),
																	'prs_gro_id' => $arrayGenero[trim($itemPersona['Sexo_Id'])],
																	'prs_doi_id' => $arrayTipoDocumento[trim($itemPersona['Tipo_Doc_Id'])],
																	'prs_doi_numero' => trim(bmgIsoToUtf($itemPersona['Nro_Doc'])),
																	'prs_fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
																	'prs_stc_id' => $arrayEstadoCivil[trim($itemPersona['E_Civil_Id'])],
																	'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																	'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
																	'prs_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																	//'prs_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
																	'prs_db_origen' => $idDbOrigen,
																	'prs_codigo_unico' => $codigoUnico
																	);

						$idPersona = $tblPersona->insert($datosPersona);

						if($idPersona !== FALSE)
						{
							$datosPersonaEmpresa = array('phe_prs_id' => $idPersona,
																					 'phe_emp_id' => $rsEmpresa['emp_id'],
																					 'phe_ema_id' => $rsEmpresaArea['ema_id'],
																					 'phe_emc_id' => $rsEmpresaCargo['emc_id'],
																					 'phe_etr_id' => $rsEmpresaTipoTrabajador['etr_id'],
																					 'phe_estado' => 1,
																					 'phe_principal' => 1
																					);

							$tblPersonaEmpresa->insert($datosPersonaEmpresa);

							$tblLog->setLog('Sync','syncPlanillaPaitaObreros',$datosPersonaEmpresa);

							$datosPersonaLocalidad = array('prl_prs_id' => $idPersona,
																						 'prl_loc_id' => $idLocalidad, // ID LOCALIDAD PAITA
																						 'prl_estado' => $arrayEstado[trim($itemPersona['Estado_Id'])],
																						 'prl_situacion' => $arraySituacion[trim($itemPersona['Situacion_Id'])],
																						 'prl_presente' => 1,
																						 'prl_db_origen' => $idDbOrigen);

							$tblPersonaLocalidad->insert($datosPersonaLocalidad);
						}
						var_dump($idPersona);
					}
				}
			}
		}
	}

	foreach($rsSqlIdsPersonal as $item)
	{
		//$whereDelete = "Personal_id = '" . $item['Personal_id'] . "' AND fecha = '" . $item['fecha'] . "'";
		$whereDelete = "Personal_id = '" . $item['Personal_id'] . "'";
		deleteWheres('_PIVOT', 'SCIRERH_2016_Personal', $whereDelete);	
	}
}

regCronLog('Finalizó', 'syncPlanillaPaitaObreros');