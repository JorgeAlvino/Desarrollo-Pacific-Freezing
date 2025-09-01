<?php
	ini_set('memory_limit', '1024M');
	//Entidad de DB:Webapp Table:ws_persona_reserva_comedor

	class Asistencia_Ds_PersonaReservaComedor extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERSONA_RESERVA_COMEDOR;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function listadoReservasNuevo($datos = ''){

			
			$listaCampos = [
				'prs_name' => 'concat_ws(" ",_prs.prs_apellido_paterno, _prs.prs_apellido_materno, _prs.prs_nombres)',
				'prs_doi_numero' => '_prs.prs_doi_numero',
				'ema_area' => '_ema.ema_cod_interno',
				'loc_nombre' => '_loc.loc_id',
			];
			
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMEDOR);
			
			$inicio = new DateTime(preg_replace('/ \(.*\)$/', '', $datos['inicio']));
			$inicio->setTimezone(new DateTimeZone('America/Lima'));
			
			$final = new DateTime(preg_replace('/ \(.*\)$/', '', $datos['final']));
			$final->setTimezone(new DateTimeZone('America/Lima'));

			$sql = new Fw_Ds_Select();
			
			$sql->select()
			->from(['_prs' => TBL_PERSONA],['prs_id','prs_doi_numero','prs_name' => 'concat_ws(" ",_prs.prs_apellido_paterno, _prs.prs_apellido_materno, _prs.prs_nombres)', 'prs_ingreso', 'prs_gro_id', 'prs_estado', 'prs_invitado'])
			->joinLeft(['_phe' => TBL_PERSONA_EMPRESA],'_phe.phe_prs_id = _prs.prs_id',['phe_etr_id'])
			->joinLeft(['_ema' => TBL_EMPRESA_AREA], '_ema.ema_id = _phe.phe_ema_id', ['ema_area' => 'IF(_prs.prs_invitado = 1, "Invitado" , _ema.ema_area)', 'ema_cod_interno'])
			->joinLeft(['_prl' => TBL_PERSONA_LOCALIDAD], '_prl.prl_prs_id = _prs.prs_id', ['prl_loc_id'])
			->joinLeft(['_loc' => TBL_LOCALIDAD],'_loc.loc_id = _prl.prl_loc_id', ['loc_nombre' => 'IF(_prs.prs_invitado = 1, "Invitado", _loc.loc_nombre)'])
			->where('(_phe.phe_principal = :principal AND _phe.phe_estado = :estado) OR (_phe.phe_principal = :principal AND _phe.phe_estado = :estado AND _prs.prs_estado != :estado AND _prs.prs_invitado = :invitado) OR (_prs.prs_invitado = :invitado AND _prs.prs_estado = :estado)', ['principal' => 1, 'estado' => 1, 'invitado' => 1] , true)
			->where('(_prl.prl_presente = :presente AND _prl.prl_estado = :estado) OR (_prl.prl_presente = :presente AND _prl.prl_estado = :estado AND _prs.prs_estado != :estado AND _prs.prs_invitado = :invitado) OR (_prs.prs_invitado = :invitado AND _prs.prs_estado = :estado)', ['presente' => 1, 'estado' => 1, 'invitado' => 1] , true);
			
			
			$sql->joinLeft(['_etr' =>TBL_EMPRESA_TIPO_TRABAJADOR], '_etr.etr_id = _phe.phe_etr_id',['etr_codigo','etr_descripcion' => 'IF(_prs.prs_invitado = 1, "Invitado", _etr.etr_descripcion)']);
			
			$sql->joinLeft(['_prc' => TBL_PERSONA_RESERVA_COMEDOR], '_prc.prc_prs_id = _prs.prs_id AND (DATE(_prc.prc_fecha_created_) BETWEEN :f_inicio AND :f_final OR _prc.prc_fecha_created_ IS NULL) AND (_prc.prc_atendido != :enProceso OR _prc.prc_atendido is null) AND (_prc.prc_estado != "Eliminado")', ['prc_prs_id', 
																								  '_prc_id' => 'GROUP_CONCAT(_prc.prc_id)',
																								  '_prc_estado' => 'GROUP_CONCAT(IF(DATE(NOW()) > DATE(_prc.prc_fecha_created_) AND _prc.prc_atendido = 0, "NoAtendido", _prc.prc_estado ))',
																								  '_prc_descuento' => 'GROUP_CONCAT(_prc.prc_descuento)',
																								  '_prc_asignado_concesionario' => 'GROUP_CONCAT(_prc.prc_asignado_concesionario)',
																								  '_prc_id_concesionario' => 'GROUP_CONCAT(_prc.prc_id_concesionario)',
																								  '_prc_tipo_reserva' => 'GROUP_CONCAT(_prc.prc_tipo_reserva)',
																								  '_prc_localidad_reserva' => 'GROUP_CONCAT(_loc_re.loc_nombre)',
																								  '_prc_localidad_reserva_id' => 'GROUP_CONCAT(_loc_re.loc_id)',
																								  '_prc_registro_reserva' => 'GROUP_CONCAT(DATE_FORMAT(_prc.prc_fecha_created_, "%Y%m%d"))',
																								  '_prc_reservado' => 'GROUP_CONCAT(_prc.prc_reservado)',
																								  '_prc_atendido' => 'GROUP_CONCAT(_prc.prc_atendido)',
																								  '_prc_localidad_ingreso' => 'GROUP_CONCAT(IF(_prc.prc_id > 0,IF(_prc.prc_loc_id_ingreso  > 0 , _loc_in.loc_nombre ,"---") ,NULL))',
																								  '_prc_registro_ingreso' => 'GROUP_CONCAT(IF(_prc.prc_id > 0 , IF(_prc.prc_loc_id_ingreso > 0, DATE_FORMAT(_prc.prc_fecha_updated_, "%Y-%m-%d") ,"---"), NULL))'])
			->joinLeft(['_loc_re' => TBL_LOCALIDAD],'_loc_re.loc_id = _prc.prc_loc_id_reserva',['loc_re_id' => '_loc_re.loc_id'])
			->joinLeft(['_loc_in' => TBL_LOCALIDAD],'_loc_in.loc_id = _prc.prc_loc_id_ingreso',['loc_in_id' => '_loc_in.loc_id'])
			->where('DATE(_prc.prc_fecha_created_) BETWEEN :f_inicio AND :f_final OR _prc.prc_fecha_created_ IS NULL', ['f_inicio' => $inicio->format('Y-m-d'), 'f_final' => $final->format('Y-m-d')], true);
			
			// ------------ Tipo de Usuario -------------------//
			
			($tipoUsuario == 2) ?  $sql->where('_phe.phe_emp_id = :empresa OR _prs.prs_invitado = :invitado', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 'invitado' => 1], true) : '' ;
			($tipoUsuario == 2) ?  $sql->where('(_prl.prl_loc_id = :localidad OR _prs.prs_invitado = :invitado) OR _prc.prc_loc_id_reserva = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 'invitado' => 1], true) : '' ;
			
			($tipoUsuario == 1 ) ? $sql->where('_phe.phe_emp_id = :empresa OR _prs.prs_invitado = :invitado', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 'invitado' => 1], true) : '' ;
			($tipoUsuario == 1 ) ? $sql->where('_prl.prl_loc_id = :localidad OR _prs.prs_invitado = :invitado', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 'invitado' => 1], true) : '' ;
			
			//-------------------------------------------------//
			
			//------------ Usuario Permitidos -----------------//
			
			//($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 5) ? $sql->where('_ema.ema_cod_interno in (24)', [], false) : '';  // Gabriel Enrique Calle
			
			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 124) ? $sql->where('_ema.ema_cod_interno in (47,42) OR _prs.prs_invitado = 1 OR _prs.prs_doi_numero = 03680104', [], false) : ''; // Adriana Isabel Boulangger
			
			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 12458) ? $sql->where('_ema.ema_cod_interno in (10, 04, 30)', [], false) : ''; // Kevin linan rivas

			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 12599) ? $sql->where('_ema.ema_cod_interno in (10, 04, 30)', [], false) : ''; // Jose litano silva
			
			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 14535) ? $sql->where('_ema.ema_cod_interno in (25, 34, 38, 44)', [], false) : ''; // walter garcia cordova

			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 69) ? $sql->where('_ema.ema_cod_interno in (47, 42)', [], false) : ''; // Oscar Daniel Leon Lacho
			
			
			
			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 14798) ? $sql->where('_ema.ema_cod_interno in (43, 37, 46)', [], false) : ''; // Jim oliver yarleque
			
			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 15068) ? $sql->where('_ema.ema_cod_interno in (54, 11, 58)', [], false) : ''; //  Antonio Espinoza
			
			//($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 17185) ? $sql->where('_ema.ema_cod_interno in (57, 58)', [], false) : '';  // Seiro hiroshi oshiyama
			
			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 8) ? $sql->where('_etr.etr_id in ('.implode(',',(new Empresas_Ds_EmpresaTipoTrabajador())->getIdTipoTrabajadorObrero()).')', [], false)  : '';  // Juliana Micaela Peña Coronado

			($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 14601) ? $sql->where('(_etr.etr_id not in ('.implode(',',(new Empresas_Ds_EmpresaTipoTrabajador())->getIdTipoTrabajadorObrero()).')) OR _prs.prs_invitado = 1', [], false)
																			   ->where('_loc.loc_id = 2 or _prs.prs_invitado = 1', [], false) : '';   // Perla del Milagro
			
			//--------------------------------------------------//
			
			($datos['prc'] != '') ? $sql->where('_prc.prc_id = :prc', ['prc' => $datos['prc']], true) : '';
			
			($datos['id'] != '') ? $sql->where('_prs.prs_id = :id', ['id' => $datos['id']], true) : '';
			
			($datos['invitado'] =="true") ? $sql->where('(_prs.prs_estado = :estado) OR _prs.prs_invitado = :invitado', ['estado' => 1, 'invitado' => 1], true) : $sql->where('(_prs.prs_estado = :estado) OR _prs.prs_invitado = :invitado', ['estado' => 1, 'invitado' => 1], true);
			
			($datos['invitado'] == "true") ? $sql->where('_prs.prs_invitado = :invitado', ['invitado' => 1], true) : '';
			
			($datos['asignado'] != '') ? $sql->where('_prc.prc_asignado_concesionario = :asignado', ['asignado' => $datos['asignado']], true) : '';
			
			//($datos['localidad']) ? $sql->where('_loc_re.loc_id in ('.$datos['localidad'].')', ['localidad' => $datos['localidad']], false) : '' ;
			
			($datos['reservado'] == "false") ? $sql->group('_prs.prs_id HAVING  COUNT(_prc.prc_id) = 0') : $sql->group('_prs.prs_id');
			
			($datos['noReservado'] == "false") ? $sql->where('_prc.prc_reservado > :reserva', ['reserva' => 0], true) : '';
			
			($datos['noReservado'] == "false" && $datos['reservado'] == "false") ?  $sql->where('_prc.prc_reservado = NULL', [], false) : '';
			
			($datos['asistencia'] == "false") ? $sql->where('_prs.prs_ingreso = :ingreso', ['ingreso' => 1], true) : '' ;
			
			
			($datos['atendido'] == "true" && $datos['noAtendido'] == "false") ? $sql->where('_prc.prc_atendido = :atendido', ['atendido' => 1], true) : '';
			
			($datos['noAtendido'] == "true" && $datos['atendido'] == "false") ? $sql->where('_prc.prc_atendido = :noAtendido', ['noAtendido' => 0], true) : '';
			
			($datos['enProceso'] != '') ? $sql->where('_prc.prc_atendido != :enProceso OR _prc.prc_atendido is null', ['enProceso' => 1], true) : $sql->where('_prc.prc_atendido != :enProceso OR _prc.prc_atendido is null', ['enProceso' => 5], true);
			
			$rsDatos = $this->paramsNuevo('_prc.prc_reservado desc', $sql , json_decode($datos['params']) , $listaCampos);
			
			$intervalo = new DateInterval('P1D');
			
			$periodo = new DatePeriod($inicio, $intervalo, $final->add(new DateInterval('P1D')));
			
			foreach($periodo as $fecha){
				
				$fechas[] = $fecha->format('Ymd');
			}
			
			foreach($rsDatos['rs'] as $key => $data){
				
				$rsDatos['rs'][$key]['_count'] = 0;
				
				$explodeFecha = explode(',',$data['_prc_registro_reserva']);
				$explodeTipo = explode(',',$data['_prc_tipo_reserva']);
				
				foreach(array_reverse($fechas, true) as $dia){
					$count = 0;
					$countAlmuerzo = 0;
					$countCena = 0;

					foreach($explodeFecha as $position => $item){
						
						if($item == $dia){
							$count++;
							($explodeTipo[$position] != 2) ?  $countAlmuerzo++ : $countCena++;
						}
					}
					
					$rsDatos['rs'][$key]['_'.$dia] =['count' => $count, 'Almuerzo' => ['count' => $countAlmuerzo ],'Cena' => ['count' => $countCena]];
					$rsDatos['rs'][$key]['_count'] = $rsDatos['rs'][$key]['_count'] + $count;
				}
				
			}
			
			return $rsDatos;
		}
		
		public function getListadoReservaComedor($datos = ''){
			
			
			$listaCampos = [
				'prc_fecha_created_' => "DATE_FORMAT( CONVERT_TZ(_prc.prc_fecha_created_, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')"
				];
				
			$fecha = new DateTime(preg_replace('/ \(.*\)$/', '', str_replace ( '_', '', $datos['fecha'])));
			$fecha->setTimezone(new DateTimeZone('America/Lima'));
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_prc' => $this->tableName ], ['prc_id', 'prc_estado', 'prc_descuento', 'prc_fecha_created_', 'prc_fecha_created_fecha' => 'DATE_FORMAT(_prc.prc_fecha_created_, "%d/%m/%Y")', 'prc_fecha_ingreso' => 'IFNULL(_prc.prc_fecha_ingreso, "---")', 'prc_tipo_reserva' => 'IF(_prc.prc_tipo_reserva = 1, "Almuerzo", "Cena")', 'prc_edit' => 'IF(DATE(NOW()) <= DATE(_prc.prc_fecha_created_) AND _prc.prc_estado = "Reservado", 1 , 0 )'])
				->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _prc.prc_prs_id', ['prs_name' => 'concat_ws(" ", _prs.prs_nombres,_prs.prs_apellido_paterno, _prs.prs_apellido_materno)'])
				->joinLeft(['_prse' => TBL_PERSONA], '_prse.prs_id = _prc.prc_id_encargado', ['prs_name_encargado' => 'IF(_prc.prc_id_encargado != 1 , concat_ws(" ", _prse.prs_nombres,_prse.prs_apellido_paterno, _prse.prs_apellido_materno), "Sistema")'])
				->joinLeft(['_locr' => TBL_LOCALIDAD],'_locr.loc_id = _prc.prc_loc_id_reserva', ['loc_nombre_registro' => '_locr.loc_nombre'])
				->joinLeft(['_loci' => TBL_LOCALIDAD],'_loci.loc_id = _prc.prc_loc_id_reserva', ['loc_nombre_ingreso' => '_loci.loc_nombre']);
				
			
			($datos['id'] != '') ? $sql->where('_prc.prc_id = :id', ['id' => $datos['id']], true) : '';
			
			($datos['persona'] != '') ? $sql->where('_prc.prc_prs_id = :persona', ['persona' => $datos['persona']], true) : '';
			
			($datos['fecha'] != '') ? $sql->where('DATE(_prc.prc_fecha_created_) BETWEEN :f_inicio AND :f_final', ['f_inicio' => $fecha->format('Y-m-d'), 'f_final' => $fecha->format('Y-m-d')], true) : '';
			
			($datos['eliminado'] == '') ? $sql->where('_prc.prc_estado != :eliminado', ['eliminado' => 'Eliminado'], true) : '';
				
			return $this->params('_prc.prc_id desc', $sql , json_decode($datos['params']) , $listaCampos);
			
		}

		public function getReservasConsumos($params = '')
		{
			$listaCampos = ['nombres'    			 		=> 'ps.prs_nombres',
											'apellido_paterno' 		=> 'ps.prs_apellido_paterno',
											'apellido_materno' 		=> 'ps.prs_apellido_materno',
											'documento_identidad' => 'ps.prs_doi_numero',
											'f_reserva' 					=> 'rc.prc_fecha_registro',
											'h_reserva'   		 		=> 'rc.prc_hora_registro',
											'f_consumo'						=> 'rc.prc_fecha_consumo',
											'h_consumo'						=> 'rc.prc_hora_consumo'];

			
			 	/*"eq" (equal to)
				"neq" (not equal to)
				"isnull" (is equal to null)
				"isnotnull" (is not equal to null)
				"lt" (less than)
				"lte" (less than or equal to)
				"gt" (greater than)
				"gte" (greater than or equal to)
				"startswith"
				"endswith"
				"contains"
				"doesnotcontain"
				"isempty"
				"isnotempty"*/

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['rc' => TBL_PERSONA_RESERVA_COMEDOR]);
					//->joinLeft(['ps' => TBL_PERSONA], 'rc.prc_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_materno', 'prs_apellido_paterno', 'prs_doi_numero'])
					//->joinLeft(['pe' => TBL_PERSONA_EMPRESA], 'ps.prs_id = pe.phe_prs_id', ['phe_etr_id']);

			$order = 'rc.prc_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{//echo count($params[0]->filter->filters);

					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_reserva')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									elseif($iFilter->field == 'f_consumo')
									{										
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_reserva')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								elseif($iFilter->field == 'f_consumo')
								{										
									if($iFilter->value != '')
									{
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$iValFilter = $iFilter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_reserva')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}									
									elseif($iFilter->field == 'f_consumo')
									{										
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_reserva')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								elseif($iFilter->field == 'f_consumo')
								{										
									if($iFilter->value != '')
									{
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$iValFilter = $iFilter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}
			
			$sql->prepare();

			//echo $sql->query();
			//var_dump($sql->debug());

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}

		public function getReservas($params = '')
		{
			$listaCampos = ['nombres'    			 		=> 'ps.prs_nombres',
											'apellido_paterno' 		=> 'ps.prs_apellido_paterno',
											'apellido_materno' 		=> 'ps.prs_apellido_materno',
											'documento_identidad' => 'ps.prs_doi_numero',
											'f_reserva' 					=> 'rc.prc_fecha_registro',
											'h_reserva'   		 		=> 'rc.prc_hora_registro',
											'f_consumo'						=> 'rc.prc_fecha_consumo',
											'h_consumo'						=> 'rc.prc_hora_consumo'];

			
			 	/*"eq" (equal to)
				"neq" (not equal to)
				"isnull" (is equal to null)
				"isnotnull" (is not equal to null)
				"lt" (less than)
				"lte" (less than or equal to)
				"gt" (greater than)
				"gte" (greater than or equal to)
				"startswith"
				"endswith"
				"contains"
				"doesnotcontain"
				"isempty"
				"isnotempty"*/

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['rc' => TBL_PERSONA_RESERVA_COMEDOR])
					->joinLeft(['ps' => TBL_PERSONA], 'rc.prc_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_materno', 'prs_apellido_paterno', 'prs_doi_numero'])
					->joinLeft(['pe' => TBL_PERSONA_EMPRESA], 'ps.prs_id = pe.phe_prs_id', ['phe_etr_id'])
					->where('rc.prc_reservado = :reservado', ['reservado' => 1], TRUE)
					->where('rc.prc_atendido = :atendido', ['atendido' => 0], TRUE);

			$order = 'rc.prc_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{//echo count($params[0]->filter->filters);

					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_reserva')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									elseif($iFilter->field == 'f_consumo')
									{										
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_reserva')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								elseif($iFilter->field == 'f_consumo')
								{										
									if($iFilter->value != '')
									{
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$iValFilter = $iFilter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_reserva')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}									
									elseif($iFilter->field == 'f_consumo')
									{										
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_reserva')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								elseif($iFilter->field == 'f_consumo')
								{										
									if($iFilter->value != '')
									{
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$iValFilter = $iFilter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}
			
			$sql->prepare();

			//echo $sql->query();
			//var_dump($sql->debug());

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}
		
//------------------------------------------------------------------------------------------------------------------//


		public function getListReservas($post = '')
		{
			
			$params = json_decode($post['params']);
			
			$listaCampos =    [
				'loc_nombre'    	=> '_loc.loc_id',
				'ema_area'			=> '_emp_area.ema_cod_interno',
				'prs_id'			=> 'per.prs_id',
				'prs_name'			=> 'per.prs_apellido_paterno',
			]; 
			
			$listaOperadores =    [
            'eq'             => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'            => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'         => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'      => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'             => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'            => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'             => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'            => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'     => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'       => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'       => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain' => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'        => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'     => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
				->from(['per' => TBL_PERSONA],['prs_id', 'prs_doi_numero','prs_name' => 'concat_ws(" ", per.prs_nombres,per.prs_apellido_paterno)'])
				->joinLeft(['_per_emp' => TBL_PERSONA_EMPRESA], '_per_emp.phe_prs_id = per.prs_id', [])
				->joinLeft(['_emp_area' => TBL_EMPRESA_AREA], '_emp_area.ema_id = _per_emp.phe_ema_id', ['ema_id', 'ema_area', 'ema_codigo','ema_cod_interno'])
				->joinLeft(['_per_loc' => TBL_PERSONA_LOCALIDAD], '_per_loc.prl_prs_id = per.prs_id', ['prl_loc_id'])
	    		->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _per_loc.prl_loc_id', ['loc_id', 'loc_nombre'])
	    		->joinLeft(array('_emp_tipo_trab' => TBL_EMPRESA_TIPO_TRABAJADOR), '_emp_tipo_trab.etr_id = _per_emp.phe_etr_id', array('etr_id', 'etr_descripcion'))
				->where('_per_emp.phe_principal = 1', array(), false)
				->where('_per_loc.prl_presente = 1', array(), false)
				->where('per.prs_estado = 1', array(), false);
				
					
	    /*	if($_SESSION[FE_USER_SESSION]['usu_prs_id'] != 1){
	    		
	    		$sql->joinLeft(['_per_per' => TBL_PERSONA_PERSONA], '_per_per.php_prs_id_dep = per.prs_id');
	    		$sql->where('_per_per.php_prs_id_sup = '.$_SESSION[FE_USER_SESSION]['usu_prs_id'], array(), false);
	    	}
	    	*/
				//->where('_per_emp.phe_emp_id = 43', array(), false);
				//->where('per.prs_id in (11,10,9,6)', array(), false);
		
        $order = '';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $totalRegistros = count($sql->fetchAll());
        
        if ($params != '' && is_array($params)) {
        	
        	if (is_object($params[0])) {
        		
        		$sql->limit($params[0]->skip, $params[0]->pageSize);
        	}
        	
        }
        

        $sql->prepare();
		
		$registros = $sql->fetchAll();
			
			//------------------------------------------------------------------------------------------------------------------------------------//
			
		
			$final = new DateTime('2023-10-20');
			$inicio = new DateTime('2023-10-27');
			//$inicio->add(new DateInterval('P1D'));
			$interval = new DateInterval('P1D');
			
			$periodo = new DatePeriod($final, $interval, $inicio);

			foreach($periodo as $fecha){
				$dias[] = $fecha->format('Ymd');
			}
			
			//$inicio->sub(new DateInterval('P1D'));
			
			$sqlx = new Fw_Ds_Select();
			
			foreach($registros as $key => $id){
				
				
				$sqlx->select()
					->from(['rs' => TBL_PERSONA_RESERVA_COMEDOR],['fecha_format' => 'DATE_FORMAT(rs.prc_fecha_created_, "%Y%m%d")', 'prc_cantidad' => 'count(rs.prc_id)', 'prc_reserva' => 'IF(rs.prc_tipo_reserva = 1, "Almuerzo", "Cena")','prc_tipo_reserva'])
					->where('rs.prc_prs_id = '.$id['prs_id'], array(), false)
					->where('DATE(prc_fecha_created_) <= "'.$inicio->format('Y-m-d').'" AND DATE(prc_fecha_created_) >= "'.$final->format('Y-m-d').'"', array(), false)
					->group('DATE(rs.prc_fecha_created_)')
					->group('rs.prc_tipo_reserva');
				$sqlx->prepare();
				
				$reservas = $sqlx->fetchAll();
				
				

				foreach($dias as $item){
					
					$keys = array_keys(array_column($reservas, 'fecha_format'),$item);
					
					$count['Almuerzo'] = ['count' => 0];
					$count['Cena'] = ['count' => 0 ];
					
					if(count($keys) > 0){
						
						$sum = 0;
						
						foreach($keys as $val){
							
							$count[$reservas[$val]['prc_reserva']] = ['count' => $reservas[$val]['prc_cantidad'] ];
							$sum = $sum + $reservas[$val]['prc_cantidad'];
								
						}
						
						if($sum > 1){
							$registros[$key]['_'.$item] = [ 'count' => $count , 'valid' => '<a class="ui basic green icon label ModalReserv" data-id="'.$id['prs_id'].'" data-date="'.$item.'"><i class="green check double icon" style="visibility: visible;"></i></a>'];
						}else{
							$registros[$key]['_'.$item] =['count' => $count ,'valid' => '<a class="ui basic green icon label ModalReserv" data-id="'.$id['prs_id'].'" data-date="'.$item.'"><i class="green check icon" style="visibility: visible;"></i></a>'];
						}
							
					}else{
						
						$registros[$key]['_'.$item]= ['count'=> $count, 'valid'=>''];
					}
					
				}
			/*	
				if($post['reserva'] != "true"){
					
					if(count($reservas) > 0){
						
						unset($registros[$key]);
						
					}
				}
				
				if($post['no_reserva'] != "true"){
					
					if(count($reservas) ==  0){
						
						unset($registros[$key]);
						
					}
				}*/
				
			}
			
			
			
			$registros = array_values($registros);
			
			return [ 'count' => $totalRegistros,'rs' => $registros];
		}
		
		
		
		public function listadoReservas($params = ''){
			
			$listaCampos =    [
				'loc_nombre'    	=> '_loc_prs.loc_id',
				'ema_area'			=> '_ema.ema_cod_interno',
				'prs_id'			=> '_prs.prs_id',
				'prs_name'			=> '_prs.prs_apellido_paterno',
			]; 
			
			
	
			
			$sql = new Fw_Ds_Select();
			
			$final = new DateTime($params[0]->f_final);
			$inicio = new DateTime($params[0]->f_inicio);
			
			if($params[0]->f_final){
				
				$final = new DateTime($params[0]->f_final);
			}else{
				$final = new DateTime('now');
			}
			
			if($params[0]->f_inicio){
				$inicio = new DateTime($params[0]->f_inicio);
			}else{
				$inicio = new DateTime('now');
			}
			
			$sql->select()
			->from(['_prs' => TBL_PERSONA],['prs_id','prs_doi_numero','prs_name' => 'concat_ws(" ", _prs.prs_nombres,_prs.prs_apellido_paterno)'])
			->joinLeft(['_prc' => TBL_PERSONA_RESERVA_COMEDOR], '_prc.prc_prs_id = _prs.prs_id', ['prc_id', 'prc_prs_id', 
																								  '_prc_tipo_reserva' => 'GROUP_CONCAT(_prc.prc_tipo_reserva)',
																								  '_prc_localidad_reserva' => 'GROUP_CONCAT(_loc_re.loc_nombre)',
																								  '_prc_registro_reserva' => 'GROUP_CONCAT(DATE_FORMAT(_prc.prc_fecha_created_, "%Y%m%d"))',
																								  '_prc_reservado' => 'GROUP_CONCAT(_prc.prc_reservado)',
																								  '_prc_atendido' => 'GROUP_CONCAT(_prc.prc_atendido)',
																								  '_prc_localidad_ingreso' => 'GROUP_CONCAT(IF(_prc.prc_id > 0,IF(_prc.prc_loc_id_ingreso  > 0 , _loc_in.loc_nombre ,"---") ,NULL))',
																								  '_prc_registro_ingreso' => 'GROUP_CONCAT(IF(_prc.prc_id > 0 , IF(_prc.prc_loc_id_ingreso > 0, DATE_FORMAT(_prc.prc_fecha_updated_, "%Y-%m-%d") ,"---"), NULL))'])
			->joinLeft(['_phe' => TBL_PERSONA_EMPRESA],'_phe.phe_prs_id = _prs.prs_id',['phe_etr_id'])
			->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _phe.phe_emp_id', ['emp_id', 'emp_nombre'])
			->joinLeft(['_ema' => TBL_EMPRESA_AREA], '_ema.ema_id = _phe.phe_ema_id', ['ema_id', 'ema_area', 'ema_codigo','ema_cod_interno'])
			->joinLeft(['_prl' => TBL_PERSONA_LOCALIDAD], '_prl.prl_prs_id = _prs.prs_id', ['prl_loc_id'])
			->joinLeft(['_etr' =>TBL_EMPRESA_TIPO_TRABAJADOR], '_etr.etr_id = _phe.phe_etr_id',['etr_codigo','etr_descripcion'])
			->joinLeft(['_loc_re' => TBL_LOCALIDAD],'_loc_re.loc_id = _prc.prc_loc_id_reserva',['loc_re_id' => '_loc_re.loc_id'])
			->joinLeft(['_loc_in' => TBL_LOCALIDAD],'_loc_in.loc_id = _prc.prc_loc_id_ingreso',['loc_in_id' => '_loc_in.loc_id'])
			->joinLeft(['_loc_prs' => TBL_LOCALIDAD],'_loc_prs.loc_id = _prl.prl_loc_id', ['loc_nombre'])
			->where('(DATE(_prc.prc_fecha_created_) <= :f_inicio AND DATE(_prc.prc_fecha_created_) >= :f_final OR _prc.prc_fecha_created_ IS NULL)', ['f_inicio' => $inicio->format('Y-m-d'), 'f_final' => $final->format('Y-m-d')], true)
			->where('_prs.prs_estado = :estadoPer', ['estadoPer' => 1], true)
			->where('(_prl.prl_presente = :presente OR _prl.prl_presente IS NULL)', ['presente' => 1], true)
			->where('(_prl.prl_estado = :estadoLoc OR _prl.prl_estado IS NULL)', ['estadoLoc' => 1], true)
			->where('(_phe.phe_principal = :principal OR _phe.phe_principal IS NULL)', ['principal' => 1], true);
			
			//->where('_etr.etr_codigo IN (18,20)', [], false);
			//->where('_prc.prc_atendido = :atendido', ['atendido' => 0], true)
			
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMEDOR);
			
			if($tipoUsuario != 1){
				
				$sql->where('_phe.phe_emp_id = :empresa', ['empresa' =>  $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);
				$sql->where('_loc_prs.loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);
				
			}else{
				
				if(count($params[0]->_empresas) > 0){
				
					$sql->where('_phe.phe_emp_id in ('.implode(',',$params[0]->_empresas).')', [], false);
				}
				
				if(count($params[0]->_localidades) > 0){
				
					$sql->where('_loc_prs.loc_id in ('.implode(',',$params[0]->_localidades).')', [], false);
				}
				
			}
			
			if(count($params[0]->_tiposTrabajadores) > 0){
				
				$sql->where('_etr.etr_codigo in ('.implode(',',$params[0]->_tiposTrabajadores).')', [], false);
			}
			
			if(count($params[0]->_areas) > 0){
				
				$sql->where('_ema.ema_cod_interno in ('.implode(',',$params[0]->_areas).')', [], false);
			}
			
			if($params[0]->_invitado != false && $params[0]->_trabajador != true){
				$sql->where('_prs.prs_invitado = :invitado', ['invitado' => 1], true);
			}
			
			if($params[0]->_invitado != true && $params[0]->_trabajador != false){
				$sql->where('_prs.prs_invitado = :invitado', ['invitado' => 0], true);
			}
			
			
			if($params[0]->_reservado != false && $params[0]->_noReservado != true){
				
				$sql->where('_prc.prc_reservado > :reserva', ['reserva' => 0], true);
			}
			
			if($params[0]->_noReservado != false && $params[0]->_reservado != true){
				$sql->group('_prs.prs_id HAVING  COUNT(_prc.prc_id) = 0');
			}else{
				$sql->group('_prs.prs_id');
			}
			
			if($params[0]->_noReservado != true && $params[0]->_reservado != true){
				
				$sql->where('_prc.prc_reservado = NULL', [], false);
			}
			
			$order = '_prc.prc_reservado desc';
			
			if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
			{
				if (is_object($params[0]->filter)) {
					if (count($params[0]->filter->filters) <= 2) {
						$where = [];
						$valWhere = [];
						foreach ($params[0]->filter->filters as $key => $filter) {
							if (count($filter->filters) == 2) {
								$iWhere = [];
								$iValWhere = [];
								foreach ($filter->filters as $iKey => $iFilter) {
									if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
									{
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										} else {
											$iValFilter = $iFilter->value;
										}
									} elseif ($iFilter->field == 'f_emision') {
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										} else {
											$iValFilter = $iFilter->value;
										}
									} else {
										$iValFilter = $iFilter->value;
									}
									
									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							} else {
								if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($filter->value != '') {
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$valFilter = $filter->value;
									}
								} elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
								{
									if ($filter->value != '') {
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$valFilter = $filter->value;
									}
								} else {
									$valFilter = $filter->value;
								}
								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}
						$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
						$sql->where($expWhere, $valWhere, TRUE);
					} else {
						$where = [];
						$valWhere = [];
						foreach ($params[0]->filter->filters as $key => $filter) {
							if (count($filter->filters) == 2) {
								$iWhere = [];
								$iValWhere = [];
								foreach ($filter->filters as $iKey => $iFilter) {
									if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
									{
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										} else {
											$iValFilter = $iFilter->value;
										}
									} elseif ($iFilter->field == 'f_emision') {
										if ($iFilter->value != '') {
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										} else {
											$iValFilter = $iFilter->value;
										}
									} else {
										$iValFilter = $iFilter->value;
									}
									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							} else {
								if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($filter->value != '') {
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$valFilter = $filter->value;
									}
								} elseif ($iFilter->field == 'f_emision') {
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$valFilter = $filter->value;
								}
								
								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}
						$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}
				
				if (is_array($params[0]->sort)) {
					$orders = [];
					foreach ($params[0]->sort as $sort) {
						$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
					}
					if (count($orders) > 0) {
						$sql->order(implode(', ', $orders));
					} else {
						$sql->order($order);
					}
				} else {
					$sql->order($order);
				}
			} else {
				$sql->order($order);
			}
			
			$sql->prepare();
			$totalRegistros = count($sql->fetchAll());
			
			if ($params != '' && is_array($params)) {
				if (is_object($params[0])) {
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();
			$registros = $sql->fetchAll();
			
			$inicio->add(new DateInterval('P1D'));
			$interval = new DateInterval('P1D');
			
			$periodo = new DatePeriod($final, $interval, $inicio);
			
			foreach($periodo as $fecha){
				$dias[] = $fecha->format('Ymd');
			}
			
			foreach($registros as $key => $data){
				
				$explodeFecha = explode(',',$data['_prc_registro_reserva']);
				$explodeTipo = explode(',',$data['_prc_tipo_reserva']);
				
				foreach($dias as $dia){
					$count = 0;
					$countAlmuerzo = 0;
					$countCena = 0;
					
					foreach($explodeFecha as $position => $item){
						
						if($item == $dia){
							$count++;
							($explodeTipo[$position] != 2) ?  $countAlmuerzo++ : $countCena++;
						}
					}
					
					$registros[$key]['_'.$dia] =['count' => $count, 'Almuerzo' => ['count' => $countAlmuerzo ],'Cena' => ['count' => $countCena]];
				}
			}
			
			return [ 'count' => $totalRegistros,'rs' => $registros];
			
		}
	}