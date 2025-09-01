<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_atencion

	class Pedidos_Ds_PedidoAtencion extends Fw_Ds_Ds
	{
		private $tableName = TBL_PEDIDO_ATENCION;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getCorrelativo($idEmpresa = '')
		{
			if($idEmpresa != '')
			{
				$sql = new Fw_Ds_Select();

				$tblPeriodo = new Main_Ds_Periodo();

				$rsPeriodo = $tblPeriodo->getPeriodoActual();

				$sql->select()
						->from(array('pa' => TBL_PEDIDO_ATENCION), array('actual'=>'MAX(pea_correlativo)'))					
						->where('pea_periodo = ?', $rsPeriodo['prd_periodo'])
						->where('pea_emp_id_destino = ?', $idEmpresa);
						
				$sql->prepare();

				$rsRecord = $sql->fetchRow();

				if($rsRecord['actual'] !== NULL)
				{
					return $rsRecord['actual'];
				}
				else
				{
					return 0;
				}
			}

			return FALSE;
		}

		public function getPedidoAtencion($idPedidoAtencion = '')
		{
			if($idPedidoAtencion != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pa' => TBL_PEDIDO_ATENCION))
						->joinInner(array('p' => TBL_PEDIDO), 'pa.pea_ped_id = p.ped_id')
						->where('pa.pea_id = ?', $idPedidoAtencion);

				$sql->prepare();

				return $sql->fetchRow();
			}

			return FALSE;
		}

		public function getAtencionesEmpresaOrganizacionAdministrador($params = '')
		{
			$listaCampos = ['atencion'    	=> 'pa.pea_codigo',
											'empresa'     	=> 'em.emp_id',
											'area'        	=> 'ea.ema_area',
											//'persona' 		=> "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
											'pedido'      	=> 'pe.ped_codigo',
											'almacen'      	=> 'eo.emo_organizacion',
											'f_registro'  	=> 'pa.pea_fecha_creacion',
											'h_registro'		=> 'pa.pea_hora_creacion'];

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
					->from(['pa' => TBL_PEDIDO_ATENCION])
					->joinLeft(['pe' => TBL_PEDIDO], 'pa.pea_ped_id = pe.ped_id', ['ped_id', 'ped_codigo'])
					->joinLeft(['em' => TBL_EMPRESA], 'pa.pea_emp_id_destino = em.emp_id', ['emp_id', 'emp_nombre'])
					->joinLeft(['ea' => TBL_EMPRESA_AREA],'pe.ped_ema_id_origen = ea.ema_id', ['ema_id', 'ema_area'])
					->joinLeft(['eo' => TBL_EMPRESA_ORGANIZACION], 'pa.pea_emo_id_destino = eo.emo_id', ['emo_id', 'emo_organizacion'])
					->joinLeft(['us' => TBL_USUARIO], 'pa.pea_usu_id_creador = us.usu_id',['usu_id', 'usu_prs_id'])
					->joinLeft(['ps' => TBL_PERSONA], 'us.usu_prs_id = prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'])
					->where('pe.ped_eliminado = :eliminado', ['eliminado' => 0], TRUE);

			$order = 'pe.ped_id DESC';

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
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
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
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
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
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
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
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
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

		public function getPedidoAtencionExtendido($idAtencion = '')
		{
			if($idAtencion != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pa' => TBL_PEDIDO_ATENCION])
						->joinLeft(['pe' => TBL_PEDIDO], 'pa.pea_ped_id = pe.ped_id', ['ped_id', 'ped_codigo', 'ped_fecha_registro', 'ped_hora_registro','ped_usu_id_creador'])
						->joinLeft(['em' => TBL_EMPRESA], 'pa.pea_emp_id_destino = em.emp_id', ['emp_id', 'emp_nombre'])
						->joinLeft(['ea' => TBL_EMPRESA_AREA],'pe.ped_ema_id_origen = ea.ema_id', ['ema_id', 'ema_area'])
						->joinLeft(['eo' => TBL_EMPRESA_ORGANIZACION], 'pa.pea_emo_id_destino = eo.emo_id', ['emo_id', 'emo_organizacion'])
						->joinLeft(['us' => TBL_USUARIO], 'pa.pea_usu_id_creador = us.usu_id',['usu_id', 'usu_prs_id'])
						->joinLeft(['ps' => TBL_PERSONA], 'us.usu_prs_id = prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'])
						->where('pe.ped_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('pa.pea_id = :atencion', ['atencion' => $idAtencion], TRUE);

				$sql->prepare();

				$rsAtencion = $sql->fetchRow();

				return $rsAtencion;
			}

			return FALSE;
		}
	}