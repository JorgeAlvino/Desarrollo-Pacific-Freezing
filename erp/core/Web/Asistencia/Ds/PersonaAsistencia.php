<?php

ini_set('memory_limit', '1024M');
//Entidad de DB:Webapp Table:ws_persona_asistencia

class Asistencia_Ds_PersonaAsistencia extends Fw_Ds_Ds
{
	private $tableName = TBL_PERSONA_ASISTENCIA;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getAsistencia($params = '')
	{
		$listaCampos =	[
			'nombres'    			=> 'ps.prs_nombres',
			'apellido_paterno' 		=> 'ps.prs_apellido_paterno',
			'apellido_materno' 		=> 'ps.prs_apellido_materno',
			'documento_identidad'	=> 'ps.prs_doi_numero',
			'f_ingreso' 			=> 'en.pra_fecha_registro',
			'h_ingreso'   		 	=> 'en.pra_hora_registro',
			'f_salida'				=> 'sl.pra_fecha_registro',
			'h_salida'				=> 'sl.pra_hora_registro',
			'empresa'				=> 'em.emp_id',
			'localidad'				=> 'lo.loc_id',
			'personal'				=> 'et.etr_id',
			'total_comision'		=> 'total_comision'
		];

		$listaOperadores =	[
			'eq' 				=> ['expr' => '%s = :%s', 				'val' => '%s'],
			'neq' 				=> ['expr' => '%s != :%s',				'val' => '%s'],
			'isnull' 			=> ['expr' =>	'%s IS NULL', 			'val' => '%s'],
			'isnotnull' 		=> ['expr' =>	'%s IS NOT NULL', 		'val' => '%s'],
			'lt' 				=> ['expr' =>	'%s < :%s', 			'val' => '%s'],
			'lte' 				=> ['expr' =>	'%s <= :%s', 			'val' => '%s'],
			'gt' 				=> ['expr' =>	'%s > :%s', 			'val' => '%s'],
			'gte' 				=> ['expr' =>	'%s >= :%s', 			'val' => '%s'],
			'startswith' 		=> ['expr' =>	'%s LIKE :%s', 			'val' => '%s%%'],
			'endswith' 			=> ['expr' =>	'%s LIKE :%s', 			'val' => '%%%s'],
			'contains' 			=> ['expr' =>	'%s LIKE :%s', 			'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' =>	'%s NOT LIKE :%s', 		'val' => '%%%s%%'],
			'isempty' 			=> ['expr' =>	'TRIM(%s) IS NULL', 	'val' => ''],
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL',	'val' => '']
		];
		
		$inicio = new DateTime('now');
		$final = new DateTime('now');
		$inicio->sub(new DateInterval('P7D'));
		
		if($params[0]->filter != NULL){
			
			foreach($params[0]->filter->filters as $filter){
				
				if($filter->field == 'f_ingreso' && $filter->operator == 'gte'){
					
					$inicio = new DateTime($filter->value);
					
				}
				
				if($filter->filters[0]->field == "f_ingreso" && $filter->filters[0]->operator == "gte"){
					
					$inicio = new DateTime($filter->filters[0]->value);
				}
				
				if($filter->filters[1]->field == "f_ingreso" && $filter->filters[1]->operator == "gte"){
					
					$inicio = new DateTime($filter->filters[1]->value);
				}
				
				
				
				if($filter->field == 'f_ingreso' && $filter->operator == 'lte'){
					$final = new DateTime($filter->value);
				}
				
				if($filter->filters[0]->field == "f_ingreso" && $filter->filters[0]->operator == "lte"){
					
					$final = new DateTime($filter->filters[0]->value);
				}
				
				if($filter->filters[1]->field == "f_ingreso" && $filter->filters[1]->operator == "lte"){
					
					$final = new DateTime($filter->filters[1]->value);
				}

			}
			
		}
	
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['en' => TBL_PERSONA_ASISTENCIA], ['pra_id', 'ingreso_id' => 'en.pra_id', 'ingreso_fecha' => 'en.pra_fecha_registro', 'ingreso_hora' => 'en.pra_hora_registro', 'refrigerio_hora_inicio' => 'en.pra_hora_refrigerio_inicio', 'refrigerio_hora_fin' => 'en.pra_hora_refrigerio_fin', 'pra_taa_codigo'])
			->joinLeft(['sl' => TBL_PERSONA_ASISTENCIA], 'en.pra_id = sl.pra_pra_id', ['salida_id' => 'sl.pra_id', 'salida_fecha' => 'sl.pra_fecha_registro', 'salida_hora' => 'sl.pra_hora_registro'])
			->joinLeft(['ps' => TBL_PERSONA], 'en.pra_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_materno', 'prs_apellido_paterno', 'prs_doi_numero'])
			->joinLeft(['pe' => TBL_PERSONA_EMPRESA], 'ps.prs_id = pe.phe_prs_id', ['phe_etr_id'])
			->joinLeft(['et' => TBL_EMPRESA_TIPO_TRABAJADOR], 'en.pra_etr_id = et.etr_id', ['etr_id', 'etr_codigo', 'etr_descripcion'])
			->joinLeft(['em' => TBL_EMPRESA], 'pe.phe_emp_id = em.emp_id', ['emp_nombre', 'emp_abreviatura'])
			->joinLeft(['lo' => TBL_LOCALIDAD], 'en.pra_loc_id = lo.loc_id', ['loc_id', 'loc_nombre'])
			//->joinLeft(['cc' => '(SELECT COUNT(ac.pac_id) as total_comision, ac.pac_pra_id FROM ws_persona_asistencia_comision as ac WHERE 1 GROUP BY ac.pac_pra_id)'], 'en.pra_id = cc.pac_pra_id', ['total_comision' => 'IFNULL(total_comision, 0)'])
			->where('en.pra_tipo = :tipo', ['tipo' => 1], TRUE)
			->where('ps.prs_estado = :estado', ['estado' => 1], TRUE) // Solo personas que están activas
			->where('pe.phe_principal = :principal', ['principal' => 1], TRUE)
			//->where('pe.phe_estado = :estado', ['estado' => 1], TRUE)
			//->where('YEAR(en.pra_fecha_registro) >= :periodo', ['periodo' => 2022], TRUE);
			->where('(DATE(en.pra_fecha_registro) >= :f_inicio AND DATE(en.pra_fecha_registro) <= :f_final)', ['f_inicio' => $inicio->format('Y-m-d'), 'f_final' => $final->format('Y-m-d')], true);
			//->where('(DATE(sl.pra_fecha_registro) <= :f_inicios AND DATE(sl.pra_fecha_registro) >= :f_finals)', ['f_inicios' => $inicio->format('Y-m-d'), 'f_finals' => $final->format('Y-m-d')], true);
		//->where('YEAR(en.pra_fecha_registro) IN (:periodo1)' , array(/*'periodo1' => 2019, */'periodo1' => 2020), TRUE);
		//->where('en.pra_loc_id <> :localidad' , array('localidad' => 0), TRUE);

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$sql->where('pe.phe_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
		$sql->where('lo.loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);
		
		// Solo localidades asignadas
		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

		//aplicar comportamiento
		$rsComportamiento = $tblUsuarioModulo->getUsuarioModuloComportamiento($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_ASISTENCIA);
		

		if (count($rsComportamiento) > 0) {
			if (isset($rsComportamiento->tipo_persona->allow) && is_array($rsComportamiento->tipo_persona->allow)) {
				$sql->where('et.etr_id IN (' . implode(', ', $rsComportamiento->tipo_persona->allow) . ')', [], FALSE);
			}

			if (isset($rsComportamiento->tipo_persona->deny) && is_array($rsComportamiento->tipo_persona->deny)) {
				$sql->where('et.etr_id NOT IN (' . implode(', ', $rsComportamiento->tipo_persona->deny) . ')', [], FALSE);
			}
		}

		$order = 'en.pra_id DESC';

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
								if ($iFilter->field == 'f_ingreso') // excepcion para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} elseif ($iFilter->field == 'f_salida') {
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
							if ($filter->field == 'f_ingreso') // excepcion para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} elseif ($iFilter->field == 'f_salida') {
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
				} else {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_ingreso') // excepcion para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} elseif ($iFilter->field == 'f_salida') {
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
							//var_dump($iValWhere);
							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_ingreso') // excepcion para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} elseif ($iFilter->field == 'f_salida') {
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

		$TotalRegistros = count($sql->fetchAll());

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function getRangoAsistencia($fechaInicio = '', $fechaFin = '')
	{
		if (is_object($fechaInicio) && is_object($fechaFin)) {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['pa' => TBL_PERSONA_ASISTENCIA])
				->where('pa.pra_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
				->where('pa.pra_fecha_registro >= :fecha_inicio AND pa.pra_fecha_registro <= :fecha_fin', ['fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')], TRUE);

			$sql->prepare();
			//echo $sql->query();

			return $sql->fetchAll();
		}

		return [];
	}
	
	
		public function getEstadoAsistencia($datos = []){
		
			$datos_estado = [];
			
			for($x = 0; $x < count($datos);$x++){
		/*		
				$select = new Fw_Ds_Select();
				
				$select->select()
				->from(['ta' => TBL_TARJETA_ASISTENCIA])
				->where('ta.taa_codigo = '.$datos[$x]);
				
				$select->prepare();
				$asistencia = $select->fetchRow();
				
				if($asistencia['taa_codigo']){
				
					$update = new Asistencia_Ds_TarjetaAsistente();
					
					 $update->update([
		                	'taa_estado' => '1',
		                	'taa_disponible' => '0',
		                	'taa_eliminado' => '0'
		        		],
		        			'taa_codigo='.$datos[$x]
		        		);
				}
				
				$selected = new Fw_Ds_Select();
				
				$selected->select()
				->from(['pa' => TBL_PERSONA_TARJETA_ASISTENCIA]);
				$selected->where('pa.pta_taa_codigo = '.$datos[$x]);
				$selected->prepare();
				$existe = $selected->fetchRow();
				
				if($existe['pta_id']){
					
					$delete = new Asistencia_Ds_PersonaTarjetaAsistencia();
					
					$delete->delete('pta_id = '.$existe['pta_id']);
				}*/
				$campo = [];
				
				$select = new Fw_Ds_Select();
				
				$select->select()
				->from(['ta' => 'ws_tarjeta_asistencia'])
				->where('ta.taa_codigo = '.$datos[$x]);
				$select->prepare();
				$asistencia = $select->fetchRow();
				
				$selected = new Fw_Ds_Select();
				
				$selected->select()
				->from(['sl' => TBL_PERSONA_ASISTENCIA])
				->where('sl.pra_taa_codigo = '.$datos[$x])
				->order('sl.pra_fecha_registro DESC');
				$selected->prepare();
				$fecha = $selected->fetchRow();
				
				switch($asistencia['taa_estado']){
					case 0: break;
					case 1: $activos[] = $datos[$x]. ' - '.$fecha['pra_fecha_registro']. ' - '.$fecha['pra_hora_registro'];break;
					case 2: $bloqueados[] =  $datos[$x].' - '.$fecha['pra_fecha_registro'].' - '.$fecha['pra_hora_registro'];break;
				}
				
				switch($asistencia['taa_disponible']){
					case 0: $disponibles[] = $datos[$x];break;
					case 1: $uso[] = $datos[$x]. ' - '.$fecha['pra_fecha_registro']. ' - '.$fecha['pra_hora_registro'];break;
					//case 2: $bloqueados[] =  $datos[$x].' - '.$fecha['pra_fecha_registro'].' - '.$fecha['pra_hora_registro'];break;
				}
				/*switch($asistencia['taa_disponible']){
					case 0: $disponible = 'disponible';break;
					case 1: $disponible = 'en uso';break;
				}*/
				
				switch($asistencia['taa_eliminado']){
					case 1: $eliminados[] = $datos[$x]. '- '. $fecha['pra_fecha_registro']. ' - '.$fecha['pra_hora_registro'];break;
				}
				
				
			/*	$selected = new Fw_Ds_Select();
				
				$selected->select()
				->from(['pa' => 'ws_persona_ws_tarjeta_asistencia']);
				$selected->where('pa.pta_taa_codigo = '.$datos[$x]);
				$selected->prepare();
				$existe = $selected->fetchRow();
				
				
					
				$campo['datos'] = ['codigo' => $asistencia['taa_codigo'],
								   'estado' => $asistencia['taa_estado'].' ('.$estado.')', 
								   'disponible' => $asistencia['taa_disponible'].' ('.$disponible.')', 
								   'eliminado' => $asistencia['taa_eliminado'].' ('.$eliminado.')',
								   'registro_salida' => $existe['pta_id']];
				
				$datos_estado[] = $campo;*/
			}
			
			
		return ['activos' => $activos, 'bloqueados' => $bloqueados, 'eliminados' => $eliminados, 'disponibles' => $disponibles, 'uso' => $uso];
	}
	
}
