<?php
	
//Entidad de DB:Webapp Table:ws_noticia

class Noticias_Ds_Noticia extends Fw_Ds_Ds
{
	private $tableName = 'ws_noticia';//TBL_NOTICIA;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getListadoNoticias($params = '', $esReporte = false)
	{
		$listaCampos =	[	'idnoticia' 			=> 'no.not_id',
							'noticia_titulo'		=> 'no.not_titulo',
							'noticia_descripcion'	=> 'no.not_descripcion',
							'f_registro'			=> 'no.not_fecha_registro',
							'h_registro'			=> 'no.not_hora_registro',
							'estado'   				=> 'no.not_estado'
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

		$sql = new Fw_Ds_Select();

		$sql->select()
				->from(array('no' => $this->tableName))
				->where('no.not_eliminado = :eliminado', array('eliminado' => 0), TRUE);
			
		$order = 'no.not_id DESC';

		if($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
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
								elseif($iFilter->field == 'f_emision')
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
							elseif($filter->field == 'f_emision')// Excepción para campo del tipo fecha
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
								elseif($iFilter->field == 'f_emision')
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
							elseif($iFilter->field == 'f_emision')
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

		$TotalRegistros = count($sql->fetchAll());

		if(!$esReporte)
		{				
			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}

	public function actualizarEstado($idNoticia = '', $estado = '', $motivo = '')
	{
		if($idNoticia != '' && $estado != '')
		{
			//registro sucesos
			global $scs;

			//registro notificacion
			global $ntf;

			$listaEstadoNoticia =	[	1 => HITO_NOTICIA_ACTIVADO,
							 			2 => HITO_NOTICIA_TERMINADO,
							 		];

			$this->update(['not_estado' => $estado], ['conditions' => 'not_id = ?', 'bind' => [$idNoticia]]);
				
			/*registrar suceso*/
			$idSuceso = $scs->registrarSuceso(PROC_NOTICIA, $idNoticia, $listaEstadoNoticia[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			if($idSuceso !== FALSE)
			{
				$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();
				$tblNoticiaDetalle->update(['nod_estado' => $estado], ['conditions' => 'nod_not_id = ?', 'bind' => [$idNoticia]]);

				$rsNoticiaDetalle = $tblNoticiaDetalle->getAll(['nod_not_id' => $idNoticia]);

				if($rsNoticiaDetalle !== FALSE)
				{
					foreach ($rsNoticiaDetalle  as $item)
					{
						$scs->registrarSuceso(PROC_NOTICIA_DETALLE, $item['nod_id'], $listaEstadoNoticia[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
					}
				}
			}
		}
	}
}