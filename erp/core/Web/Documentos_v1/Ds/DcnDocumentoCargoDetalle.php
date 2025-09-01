<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_documento_cargo_detalle

	class Documentos_Ds_DcnDocumentoCargoDetalle extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_documento_cargo_detalle';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function listaDocumentos($idCargo = '', $params = '')
		{
			$listaCampos =	[	'clase'    		=> 'do.dcu_cdo_id',
								'tipo'       	=> 'do.dcu_tdo_id',
								'empresa'   	=> 'do.dcu_emp_id',
								'area'      	=> 'do.dcu_ema_id',
								'localidad'		=> 'do.dcu_loc_id',
								'ruc_dni' 		=> 'do.dcu_rte_numero',
								'persona' 		=> 'do.dcu_rte_nombre',
								'estado'    	=> 'do.dcu_estado',
								'importe'   	=> 'do.dcu_importe',
								'f_registro'	=> 'do.dcu_fecha_registro'
							];
		
			$listaOperadores =	[	'eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
									'neq'				=> ['expr' => '%s != :%s',				'val' => '%s'],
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

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['dd' => $this->tableName])
					->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'dd.dcd_dcu_id = do.dcu_id')
					->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
					->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
					->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
					->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
					->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
					->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
					->where('dd.dcd_dcc_id = :idcargo', ['idcargo' => $idCargo], TRUE)
					->where('dd.dcd_eliminado = :eliminado', ['eliminado' => 0], TRUE);				

			$order = 'dd.dcd_id DESC';

			if($params != '' && is_array($params)) // Para aplicación de filtros y órdenes segun envío del kendo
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

		public function getNroItemsCargo($idCargo = '')
		{
			if($idCargo != '')
			{
				$sql = new Fw_Ds_Select;

				$sql->select()
						->from(['dd' => $this->tableName], ['total' => 'COUNT(dcd_dcc_id)'])
						->where('dcd_dcc_id = :idcargo', ['idcargo' => $idCargo], TRUE)
						->where('dcd_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->group('dcd_dcc_id');

				$sql->prepare();

				$recorSet = $sql->fetchRow();

				if($recorSet !== FALSE)
				{
					return $recorSet['total'];
				}
			}

			return 0;
		}

		public function cambiarEstado($idCargoDocumento = '', $estado = 0)
		{
			if($idCargoDocumento != '' && $estado != '')
			{
				$this->update(['dcd_estado' => $estado], ['conditions' => 'dcd_dcc_id = ?', 'bind' => [$idCargoDocumento]]);
			}
		}

		public function eliminarItemCargo($idCargo = '', $idItem = '', $idDocumento = '')
		{
			if($idCargo !='' && $idItem != '' && $idDocumento != '')
			{
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento;

				$this->update(['dcd_eliminado' => 1], ['conditions' => 'dcd_id = ?', 'bind' => [$idItem]]);

				$tblDcnDocumento->cambiarSituacion($idDocumento, DCN_DOCUMENTO_SITUACION_TENENCIA);
			}
		}
	}