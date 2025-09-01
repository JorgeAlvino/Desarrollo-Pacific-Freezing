#! /bin/php -c /etc/php.ini
<?php

class Main_Fe_TestStockSincronizacion
{
	public function render()
  {
  	
  	$empresas = [
    	19 => 'PLMSG',
    	20 => 'PLPFZ',
    	42 => 'PLMARCAMPO',
    	43 => 'PLPFM'
	];
	
	$fechaRegistro = new DateTime();

	//$fecha = new DateTime('2025-01-14 15:00:00');
	
	$personal = [];
	
	//------------------------------------------------------------------ Carga de datos del startsoft ----------------------------------------------------------------------------------------//
	
	foreach($empresas as $keyEmpresa => $empresa) {
		
		//$trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TRABAJADORES');
		//$trabajadores = (new Fw_Ds_MsSqlPivot())->getMainSelectWhere('_MAIN_SELECT_WHERE','PLMSG', $empresa,'CONVERT(date,FECHAEDIT)', $fecha->format('Y-m-d'));
		//$trabajadores = (new Fw_Ds_MsSqlPivot())->getMainSelectWhere('_MAIN_SELECT_WHERE', $empresa , 'TRABAJADORES','CONVERT(date,FECHAEDIT)', $fecha->format('Y-m-d'));
		//$trabajadores = (new Fw_Ds_MsSqlPivot())->getMainSelectWhere('_MAIN_SELECT_WHERE','PLMSG', $empresa,'SITUACIÓN',);

		$trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAllWhere($empresa, 'TRABAJADORES' ,"CONVERT(date, FECHAEDIT) BETWEEN DATEADD(DAY, -5, CAST(GETDATE() AS DATE)) AND CAST(GETDATE() AS DATE)");
		
		foreach ($trabajadores as $keyTrabajador => $trabajador) {
			
			if (trim($trabajador['DOCIDEN']) != '') {

				if($personal[trim($trabajador['DOCIDEN'])] == null){
					
					$personal[utf8_encode(trim($trabajador['DOCIDEN']))] = [
						'CODTRAB'		=>	utf8_encode(trim($trabajador['CODTRAB'])),  		// Codigo 
						'DOCIDEN'		=>	utf8_encode(trim($trabajador['DOCIDEN'])),			// DNI 
						'NOMBRE'		=>	utf8_encode(trim($trabajador['NOMBRE'])),			// Nombres 
						'APEPAT'		=>	utf8_encode(trim($trabajador['APEPAT'])),			// Apellido Paterno 
						'APEMAT'		=>	utf8_encode(trim($trabajador['APEMAT'])),			// Apellido Materno 
						'TIPDOC'		=>  utf8_encode(trim($trabajador['TIPDOC'])),			// Tipo Documento 
						'FECHANAC'		=>	utf8_encode(trim($trabajador['FECHANAC'])),			// Fecha Nacimiento
						'SEXO'			=>	utf8_encode(trim($trabajador['SEXO'])),				// Sexo (Generó)
						'SITUACIÓN'		=>	utf8_encode(trim($trabajador['SITUACIÓN'])),		// Situación (Estado)
						'ESTADOCIVIL'	=>	utf8_encode(trim($trabajador['ESTADOCIVIL'])),		// Estado Civil
						'EMAIL'			=>	utf8_encode(trim($trabajador['EMAIL'])),			// Email
						'TELEFONO'		=>	utf8_encode(trim($trabajador['TELEFONO'])),			// Telefono
						'AREA'			=>	utf8_encode(trim($trabajador['AREA'])),				// Codigo Area
						'DEPARTAMENTO'	=>	utf8_encode(trim($trabajador['DEPARTAMENTO'])),		// Nombre Area
						'COD_CARGO'		=>	utf8_encode(trim($trabajador['COD_CARGO'])),		// Codigo Cargo
						'CARGO'			=>	utf8_encode(trim($trabajador['CARGO'])),			// Nombre Cargo
						'TIPOTRAB'		=>	utf8_encode(trim($trabajador['TIPOTRAB'])),			// Tipo Trabajador
						'TIPCTAX'		=>	utf8_encode(trim($trabajador['TIPCTAX'])),			// Localidad
						'FECHAEDIT'		=>	utf8_encode(trim($trabajador['FECHAEDIT'])),		// Fecha de la ultima modificación
						'EMPRESA'		=>	$keyEmpresa,										// Empresa
						'SITUACIÓN'		=>	$trabajador['SITUACIÓN']
					];
					
					
				}else{
					
					if($trabajador['SITUACIÓN'] <= 1){
						
						$personal[utf8_encode(trim($trabajador['DOCIDEN']))] = [
							'CODTRAB'		=>	utf8_encode(trim($trabajador['CODTRAB'])),  		// Codigo 
							'DOCIDEN'		=>	utf8_encode(trim($trabajador['DOCIDEN'])),			// DNI 
							'NOMBRE'		=>	utf8_encode(trim($trabajador['NOMBRE'])),			// Nombres 
							'APEPAT'		=>	utf8_encode(trim($trabajador['APEPAT'])),			// Apellido Paterno 
							'APEMAT'		=>	utf8_encode(trim($trabajador['APEMAT'])),			// Apellido Materno 
							'TIPDOC'		=>  utf8_encode(trim($trabajador['TIPDOC'])),			// Tipo Documento 
							'FECHANAC'		=>	utf8_encode(trim($trabajador['FECHANAC'])),			// Fecha Nacimiento
							'SEXO'			=>	utf8_encode(trim($trabajador['SEXO'])),				// Sexo (Generó)
							'SITUACIÓN'		=>	utf8_encode(trim($trabajador['SITUACIÓN'])),		// Situación (Estado)
							'ESTADOCIVIL'	=>	utf8_encode(trim($trabajador['ESTADOCIVIL'])),		// Estado Civil
							'EMAIL'			=>	utf8_encode(trim($trabajador['EMAIL'])),			// Email
							'TELEFONO'		=>	utf8_encode(trim($trabajador['TELEFONO'])),			// Telefono
							'AREA'			=>	utf8_encode(trim($trabajador['AREA'])),				// Codigo Area
							'DEPARTAMENTO'	=>	utf8_encode(trim($trabajador['DEPARTAMENTO'])),		// Nombre Area
							'COD_CARGO'		=>	utf8_encode(trim($trabajador['COD_CARGO'])),		// Codigo Cargo
							'CARGO'			=>	utf8_encode(trim($trabajador['CARGO'])),			// Nombre Cargo
							'TIPOTRAB'		=>	utf8_encode(trim($trabajador['TIPOTRAB'])),			// Tipo Trabajador
							'TIPCTAX'		=>	utf8_encode(trim($trabajador['TIPCTAX'])),			// Localidad
							'FECHAEDIT'		=>	utf8_encode(trim($trabajador['FECHAEDIT'])),		// Fecha de la ultima modificación
							'EMPRESA'		=>	$keyEmpresa,										// Empresa
							'SITUACIÓN'		=>	$trabajador['SITUACIÓN']
						];
						
					}
					
				}
				
	        }
	    }
	    
	}

	var_dump($personal);
	exit();


	//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------//
	
	//------------------------------------------------------------------ Array de datos para las validaciones ------------------------------------------------------------------//
	
	$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
	$tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
	$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
	$tblTipoDocumento = new Personas_Ds_TipoDocumentoIdentidad();
	
	$rsEmpresaArea = $tblEmpresaArea->getAll();							// Array de todas las areas que se encuentran en la bd del ERP
	$rsEmpresaCargo = $tblEmpresaCargo->getAll();						// Array de todos los cargos que se encuentran en la bd del ERP
	$rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getAll();		// Array de todos los tipos de trabajador que se encuentraen en la bd del ERP
	$rsTipoDocumento = $tblTipoDocumento->getAll();						// Array de todos los tipos de documentos de indentidad que se encuentraen en la bd del ERP
	
	$estadoCivil = [													// Array de codigo de estado civil
		//Starsoft => ERP
		0 => 1, //Soltero
		1 => 2, //Casado
		2 => 5, //Conviviente
		3 => 4, //Divorciado
		4 => 3, //Viudo
	];
	
	$estado = [
		0 => ['prs' => ID_PERSONA_ESTADO_ACTIVO, 'usu' => ID_USUARIO_ESTADO_ACTIVO],
		1 => ['prs' => ID_PERSONA_ESTADO_ACTIVO, 'usu' => ID_USUARIO_ESTADO_ACTIVO],
		2 => ['prs' => ID_PERSONA_ESTADO_DE_BAJA, 'usu' => ID_USUARIO_ESTADO_BLOQUEADO],
		3 => ['prs' => ID_PERSONA_ESTADO_DE_BAJA, 'usu' => ID_USUARIO_ESTADO_BLOQUEADO],
		4 => ['prs' => ID_PERSONA_ESTADO_BLOQUEADO, 'usu' => ID_USUARIO_ESTADO_BLOQUEADO]
	];
	
	$localidades = [
		19 => [
			1 => ID_LOCALIDAD_LIMA,
			2 => ID_LOCALIDAD_LIMA,
			3 => ID_LOCALIDAD_SULLANA,
			4 => ID_LOCALIDAD_SULLANA
			],
		20 => [
			1 => ID_LOCALIDAD_LIMA,
			2 => ID_LOCALIDAD_LIMA, 
			3 => ID_LOCALIDAD_PAITA,
			4 => ID_LOCALIDAD_PAITA
			],
		42 => [
			1 => ID_LOCALIDAD_LIMA,
			2 => ID_LOCALIDAD_PAITA,
			3 => ID_LOCALIDAD_PAITA,
			4 => ID_LOCALIDAD_SULLANA,
			5 => ID_LOCALIDAD_SULLANA,
			6 => ID_LOCALIDAD_PAITA,
			7 => ID_LOCALIDAD_SULLANA,
			8 => ID_LOCALIDAD_CHALACALA
			],
		43 => [
			1 => ID_LOCALIDAD_CHALACALA,
			2 => ID_LOCALIDAD_CHALACALA,
			3 => ID_LOCALIDAD_CHALACALA,
			4 => ID_LOCALIDAD_LIMA,
			5 => ID_LOCALIDAD_CHALACALA,
			6 => ID_LOCALIDAD_LIMA
			]
		];
		
	//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------//
	
	//------------------------------------------------------------------ Bucle para verificar, actualizar y/o insertar datos al ERP --------------------------------------------//
	$tblPersona = new Personas_Ds_Persona();
	$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
	$tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();
	$tblUsuario = new Usuarios_Ds_Usuario();
	
	foreach($personal as $persona){
		
		var_dump($persona['DOCIDEN']);
		
		$idTipoDocumento = $rsTipoDocumento[array_search($persona['TIPDOC'], array_column($rsTipoDocumento,'tdi_codigo'))]['tdi_id'];
		
		$rsPersona = $tblPersona->getRow(['prs_doi_id' => $idTipoDocumento, 'prs_doi_numero' => $persona['DOCIDEN']]);

		if(!$rsPersona){
			
			 $dataPersona = [
			 	'prs_codigo_unico'		=>	$tblPersona->generarCodigoUnicoPersona(),
			 	'prs_nombres'			=>	$persona['NOMBRE'],
			 	'prs_apellido_paterno'	=>	$persona['APEPAT'],
			 	'prs_apellido_materno'	=>	$persona['APEMAT'],
			 	'prs_gro_id'			=>	($persona['SEXO'] == 0) ? 2 : 1,
			 	'prs_doi_id'			=>	$idTipoDocumento,
			 	'prs_doi_numero'		=>	$persona['DOCIDEN'],
			 	'prs_fecha_nacimiento'	=>	$persona['FECHANAC'],
			 	'prs_stc_id'			=>	$estadoCivil[$persona['ESTADOCIVIL']],
			 	'prs_email_1'			=>	$persona['EMAIL'],
			 	'prs_telefono_1'		=>	$persona['TELEFONO'],
			 	'prs_fecha_registro'	=>	$fechaRegistro->format('Y-m-d'),
			 	'prs_hora_registro'		=>	$fechaRegistro->format('H:i:s'),
			 	'prs_estado'			=>	$estado[$persona['SITUACIÓN']]['prs'],
			 	'prs_situacion'			=>	$persona['SITUACIÓN']
			 ];
			 
			 $idPersona = $tblPersona->insert($dataPersona);
			
		}
		
		if($rsPersona){
			
			$dataPersona = [
				'prs_nombres'           => $persona['NOMBRE'],
				'prs_apellido_paterno'  => $persona['APEPAT'],
				'prs_apellido_materno'  => $persona['APEMAT'],
				'prs_gro_id'            => ($persona['SEXO'] == 0) ? 2 : 1,
				'prs_fecha_nacimiento'  => $persona['FECHANAC'],
				'prs_stc_id'            => $estadoCivil[$persona['ESTADOCIVIL']],
				'prs_email_1'           => $persona['EMAIL'],
				'prs_telefono_1'        => $persona['TELEFONO'],
				'prs_estado'            => $estado[$persona['SITUACIÓN']]['prs'],
				'prs_situacion'         => $persona['SITUACIÓN']
			];

			if($persona['SITUACIÓN'] <= 1){

				$dataPersona['prs_invitado'] = 0;
			}
			
			$update = $tblPersona->update($dataPersona, ['conditions' => 'prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);

	
			$tblUsuario->update(['usu_estado' => $estado[$persona['SITUACIÓN']]['usu']], ['conditions' => 'usu_prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);
			
			$idPersona = $rsPersona['prs_id'];
			
		}
		
		//---------------------------------------------------------- Validación de cargo, area y tipo trabajador ----------------------------------------------------------//
		
		if($persona['AREA'] != ' ' && $persona['AREA'] != ''){
			
			$PersonaArea = array_values(array_filter($rsEmpresaArea, function($value, $key) use ($persona) { return $value['ema_emp_id'] == $persona['EMPRESA'] && $value['ema_codigo'] == floatval($persona['AREA']); }, ARRAY_FILTER_USE_BOTH));
		
			if(count($PersonaArea) == 0){
			
				$area = (new Fw_Ds_MsSqlPivot())->getMainSelectWhere('_MAIN_SELECT_WHERE', $empresas[$persona['EMPRESA']], 'AREASTRAB','CODCCOSTO', $persona['AREA']);
			
				$idEmpresaArea = $tblEmpresaArea->insert(['ema_codigo' => $area[0]['CODCCOSTO'], 'ema_area' => utf8_encode(trim($area[0]['NOMBRE'])), 'ema_emp_id' => $persona['EMPRESA'], 'ema_estado' => 1, 'ema_fecha_sync' => $fechaRegistro->format('Y-m-d H:m:s')]);
				
				$newArea = ['ema_id' => $idEmpresaArea, 'ema_codigo' => $area[0]['CODCCOSTO'], 'ema_area' => utf8_encode(trim($area[0]['NOMBRE'])), 'ema_emp_id' => $persona['EMPRESA'],'ema_estado' => 1];
			
				$rsEmpresaArea[] = $newArea;
				$PersonaArea[0] = $newArea;
			}
			
		}
		
		
		
		
		if($persona['COD_CARGO'] != ' ' && $persona['COD_CARGO'] != ''){
			
			$PersonaCargo = array_values(array_filter($rsEmpresaCargo, function($value, $key) use ($persona) { return $value['emc_emp_id'] == $persona['EMPRESA'] && $value['emc_codigo'] == floatval($persona['COD_CARGO']); }, ARRAY_FILTER_USE_BOTH));
		
			if(count($PersonaCargo) == 0){
				
				$cargo = (new Fw_Ds_MsSqlPivot())->getMainSelectWhere('_MAIN_SELECT_WHERE', $empresas[$persona['EMPRESA']], 'CARGOS','CODIGO', $persona['COD_CARGO']);
				
				$idEmpresaCargo = $tblEmpresaCargo->insert(['emc_codigo' => $cargo[0]['CODIGO'], 'emc_cargo' => utf8_encode(trim($cargo[0]['CARGO'])), 'emc_emp_id' => $persona['EMPRESA'], 'emc_estado' => 1,'emc_fecha_sync' => $fechaRegistro->format('Y-m-d H:m:s')]);
				
				$newCargo = ['emc_id' => $idEmpresaCargo, 'emc_codigo' => $cargo[0]['CODIGO'], 'emc_cargo' => utf8_encode(trim($cargo[0]['CARGO'])), 'emc_emp_id' => $persona['EMPRESA'],'emc_estado' => 1];
			
				$rsEmpresaCargo[] = $newCargo;
				$PersonaCargo[0] = $newCargo;
				
			}
			
		}
		
		
		if($persona['TIPOTRAB'] != ' ' && $persona['TIPOTRAB'] != ''){
			
			$PersonaTipoTrabajador = array_values(array_filter($rsEmpresaTipoTrabajador, function($value, $key) use ($persona) { return $value['etr_emp_id'] == $persona['EMPRESA'] && $value['etr_codigo'] == floatval($persona['TIPOTRAB']); }, ARRAY_FILTER_USE_BOTH));
		
			if(count($PersonaTipoTrabajador) == 0){
				
				$tipoTrabajador = (new Fw_Ds_MsSqlPivot())->getMainSelectWhere('_MAIN_SELECT_WHERE', $empresas[$persona['EMPRESA']], 'TIPOSTRAB','TIPTRAB', $persona['TIPOTRAB']);
				
				$idTipoTrabajador = $tblEmpresaTipoTrabajador->insert(['etr_codigo' => $tipoTrabajador[0]['TIPTRAB'], 'etr_descripcion' => utf8_encode(trim($tipoTrabajador[0]['DESCRIP'])), 'etr_emp_id' => $persona['EMPRESA'], 'etr_estado' => 1, 'etr_fecha_sync' => $fechaRegistro->format('Y-m-d H:m:s')]);
				
				$newTipoTrabajador= ['etr_id' => $idTipoTrabajador, 'etr_codigo' => $tipoTrabajador[0]['TIPTRAB'], 'etr_descripcion' => utf8_encode(trim($tipoTrabajador[0]['DESCRIP'])), 'etr_emp_id' => $persona['EMPRESA'],'etr_estado' => 1];
			
				$rsEmpresaTipoTrabajador[] = $newTipoTrabajador;
				$PersonaTipoTrabajador[0] = $newTipoTrabajador;
				
			}
			
		}
		
		$rsPersonaEmpresa = $tblPersonaEmpresa->getRow(['phe_prs_id' => $idPersona, 'phe_emp_id' => $persona['EMPRESA']]);
		
		$tblPersonaEmpresa->update(['phe_ema_id' => null, 'phe_emc_id' => null, 'phe_etr_id' => null, 'phe_principal' => 0], ['conditions' => 'phe_prs_id = ?', 'bind' => [$idPersona]]);
		
		if(!$rsPersonaEmpresa){
			
			$dataPersonaEmpresa = [
				'phe_prs_id'	=>	$idPersona,
				'phe_emp_id'	=>	$persona['EMPRESA'],
				'phe_ema_id'	=>	$PersonaArea[0]['ema_id'],
				'phe_emc_id'	=>	$PersonaCargo[0]['emc_id'],
				'phe_etr_id'	=>	$PersonaTipoTrabajador[0]['etr_id'],
				'phe_estado'	=>	1,
				'phe_invisible'	=>	0,
				'phe_principal'	=>	1
			];
			
			$idPersonaEmpresa = $tblPersonaEmpresa->insert($dataPersonaEmpresa);
		}
		
		if($rsPersonaEmpresa){
			
			$dataPersonaEmpresa = [
				'phe_ema_id'	=>	$PersonaArea[0]['ema_id'],
				'phe_emc_id'	=>	$PersonaCargo[0]['emc_id'],
				'phe_etr_id'	=>	$PersonaTipoTrabajador[0]['etr_id'],
				'phe_estado'	=>	1,
				'phe_invisible'	=>	0,
				'phe_principal'	=>	1
			];
			
			$tblPersonaEmpresa->update($dataPersonaEmpresa, ['conditions' => 'phe_id = ?', 'bind' => [$rsPersonaEmpresa['phe_id']]]);
			
		}
		
		if($persona['TIPCTAX'] != ' ' && $persona['TIPCTAX'] != '' ){
			
			$rsPersonaLocalidad = $tblPersonaLocalidad->getRow(['prl_prs_id' => $idPersona, 'prl_loc_id' => $localidades[$persona['EMPRESA']][$persona['TIPCTAX']]]);
		}else{
			$rsPersonaLocalidad = $tblPersonaLocalidad->getRow(['prl_prs_id' => $idPersona, 'prl_loc_id' => 1]);
		}
		
		$tblPersonaLocalidad->update(['prl_estado' => 2, 'prl_presente' => 0], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);
		
		if(!$rsPersonaLocalidad){
			
			$dataPersonaLocalidad = [
				'prl_prs_id'	=>	$idPersona,
				'prl_loc_id'	=>	$localidades[$persona['EMPRESA']][$persona['TIPCTAX']],
				'prl_estado'	=>	1,
				'prl_presente'	=>	1
			];
			
			$idPersonaLocalidad = $tblPersonaLocalidad->insert($dataPersonaLocalidad);
		}
		
		if($rsPersonaLocalidad){
			
			$dataPersonaLocalidad = [
				'prl_estado'	=>	1,
				'prl_presente'	=>	1
			];
			
			$tblPersonaLocalidad->update($dataPersonaLocalidad, ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
		}
		
		var_dump('Sincronización completa del dni '.$persona['DOCIDEN']);
	}

	var_dump('listo');
  	
  }
	
}

