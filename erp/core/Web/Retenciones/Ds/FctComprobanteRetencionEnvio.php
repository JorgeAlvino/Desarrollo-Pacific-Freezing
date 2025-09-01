<?php
	
	//Entidad de DB:Webapp Table:ws_fct_comprobante_retencion_envio
											 
	class Retenciones_Ds_FctComprobanteRetencionEnvio extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_COMPROBANTE_RETENCION_ENVIO;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getRetencionesEnvioAdministrador($params = '')
		{

			$listaCampos = ['empresa' => 'crn_emp_id',
											'fecha_envio' => 'crn_fecha_envio',
											'nombre_envio' => 'crn_nombre_formato',
											'estado' => 'crn_estado',
											'fecha_registro' => 'crn_fecha_registro'];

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
					->from(['rn' => TBL_FCT_COMPROBANTE_RETENCION_ENVIO])
					->joinLeft(['em' => TBL_EMPRESA], 'rn.crn_emp_id = em.emp_id', ['emp_id', 'emp_razon_social']);

			$order = 'rn.crn_id DESC';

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
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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

		public function getRetencionesEnvioOrigen($params = '')
		{

			$listaCampos = ['empresa' => 'crn_emp_id',
											'fecha_envio' => 'crn_fecha_envio',
											'nombre_envio' => 'crn_nombre_formato',
											'estado' => 'crn_estado',
											'fecha_registro' => 'crn_fecha_registro'];

			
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
					->from(['rn' => TBL_FCT_COMPROBANTE_RETENCION_ENVIO])
					->joinLeft(['em' => TBL_EMPRESA], 'rn.crn_emp_id = em.emp_id', ['emp_id', 'emp_razon_social']);

			$order = 'rn.crn_id DESC';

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
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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

		public function getRetencionesEnvio($params = '')
		{

			$listaCampos = ['empresa' => 'crn_emp_id',
											'fecha_envio' => 'crn_fecha_envio',
											'nombre_envio' => 'crn_nombre_formato',
											'estado' => 'crn_estado',
											'fecha_registro' => 'crn_fecha_registro'];

			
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
					->from(['rn' => TBL_FCT_COMPROBANTE_RETENCION_ENVIO])
					->joinLeft(['em' => TBL_EMPRESA], 'rn.crn_emp_id = em.emp_id', ['emp_id', 'emp_razon_social']);

			$order = 'rn.crn_id DESC';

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
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
									if($iFilter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
								if($filter->field == 'fecha_emision')// excepcion para campo del tipo fecha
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
	}