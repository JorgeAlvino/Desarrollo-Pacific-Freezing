 <?php

class Encuestas_Ds_Encuesta extends Fw_Ds_Ds
{
	private $tableName = TBL_ENCUESTA;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getListadoEncuestaAdministrador($params = '', $esReporte = false)
	{
		$listaCampos =	[	'enc_id' 				=> 'en.enc_id',
							'localidad'				=> 'lo.loc_id',
							'enc_prs_doi_numero'   	=> 'en.enc_prs_doi_numero',
							'colaborador' 			=> 'CONCAT(enc_prs_nombres," ",enc_prs_apellido_paterno," ",enc_prs_apellido_materno)',
							'f_registro'			=> 'en.enc_fecha_registro',
							'h_registro'			=> 'en.enc_hora_registro',
							'enc_estado'   			=> 'en.enc_estado'
						];

		$listaOperadores =	[	'eq' 				=> ['expr' => '%s = :%s', 				'val' => '%s'],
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
								'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
							];

		$fechaHoy = new DateTime();

		$sql = new Fw_Ds_Select();

		$sql->select()
				->from(array('en' => $this->tableName), array('enc_id', 'enc_prs_doi_numero', 'colaborador' => 'CONCAT_WS(" ", enc_prs_nombres, enc_prs_apellido_paterno, enc_prs_apellido_materno)', 'enc_pregunta_1', 'enc_pregunta_2', 'enc_pregunta_3', 'enc_pregunta_4', 'enc_pregunta_5', 'enc_pregunta_6', 'enc_pregunta_7', 'enc_pregunta_8', 'enc_pregunta_9', 'enc_pregunta_10', 'enc_pregunta_11', 'enc_pregunta_12', 'enc_pregunta_13', 'enc_estado', 'enc_fecha_registro', 'enc_hora_registro'))
				->joinLeft(['lo' => TBL_LOCALIDAD], 'lo.loc_id = en.enc_loc_id', ['loc_id', 'loc_nombre'])
				->where('en.enc_eliminado = :eliminado', array('eliminado' => 0), TRUE);

		//$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		//$sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
		$sql->where('en.enc_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

		$order = 'en.enc_id DESC';

		if($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
		{
			if(is_object($params[0]->filter))
			{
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
								if($iFilter->field == 'f_registro')// Excepción para campo del tipo fecha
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
							if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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
								if($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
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
							if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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

	public function getListadoEncuestaOperador($params = '', $esReporte = false)
	{
		$listaCampos =	[	'enc_id' 				=> 'en.enc_id',
							'localidad'				=> 'lo.loc_id',
							'enc_prs_doi_numero'   	=> 'en.enc_prs_doi_numero',
							'colaborador' 			=> 'CONCAT(enc_prs_nombres," ",enc_prs_apellido_paterno," ",enc_prs_apellido_materno)',
							'f_registro'			=> 'en.enc_fecha_registro',
							'h_registro'			=> 'en.enc_hora_registro',
							'enc_estado'   			=> 'en.enc_estado'
						];

		$listaOperadores =	[	'eq' 				=> ['expr' => '%s = :%s', 				'val' => '%s'],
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
								'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
							];

		$fechaHoy = new DateTime();

		$sql = new Fw_Ds_Select();

		$sql->select()
				->from(array('en' => $this->tableName), array('enc_id', 'enc_prs_doi_numero', 'colaborador' => 'CONCAT_WS(" ", enc_prs_nombres, enc_prs_apellido_paterno, enc_prs_apellido_materno)', 'enc_pregunta_1', 'enc_pregunta_2', 'enc_pregunta_3', 'enc_pregunta_4', 'enc_pregunta_5', 'enc_pregunta_6', 'enc_pregunta_7', 'enc_pregunta_8', 'enc_pregunta_9', 'enc_pregunta_10', 'enc_pregunta_11', 'enc_pregunta_12', 'enc_pregunta_13', 'enc_estado', 'enc_fecha_registro', 'enc_hora_registro'))
				->joinLeft(['lo' => TBL_LOCALIDAD], 'lo.loc_id = en.enc_loc_id', ['loc_id', 'loc_nombre'])
				->where('en.enc_fecha_registro = :fecha_actual', array('fecha_actual' => $fechaHoy->format('Y-m-d')), TRUE)
				->where('en.enc_eliminado = :eliminado', array('eliminado' => 0), TRUE);

		//$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		//$sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
		$sql->where('en.enc_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

		$order = 'en.enc_id DESC';

		if($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
		{
			if(is_object($params[0]->filter))
			{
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
								if($iFilter->field == 'f_registro')// Excepción para campo del tipo fecha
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
							if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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
								if($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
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
							if($filter->field == 'f_registro') // Excepción para campo del tipo fecha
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
}