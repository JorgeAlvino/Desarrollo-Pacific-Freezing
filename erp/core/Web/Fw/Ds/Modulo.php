<?php
	
//Entidad de DB:Webapp Table:ws_modulo

class Fw_Ds_Modulo extends Fw_Ds_Ds
{
	private $tableName = TBL_MODULO;

	function __construct()
	{
		$this->table = $this->tableName;
	}		

	public function getListaModulos($idPadre = 0, $listaUsuarioModulo = [])
	{
		$rsModulos = $this->getAll(array('mod_padre_id' => $idPadre, 'mod_estado' => 1, 'mod_visible' => 0));

		if($rsModulos !== FALSE)
		{
			foreach($rsModulos as $mKey => $mVal)
			{
				if(is_array($listaUsuarioModulo))
				{
					foreach ($listaUsuarioModulo as $item)
					{
						if($item['uhm_mod_id'] == $mVal['mod_id'])
						{
							$rsModulos[$mKey]['selected'] = 1;
						}
					}
				}
				$rsModulos[$mKey]['submodulo'] = $this->getListaModulos($mVal['mod_id'], $listaUsuarioModulo);
			}
		}
		return $rsModulos;
	}

	public function getModulosPadre()
	{
		$rsModulos = $this->getAll(['mod_padre_id' => 0]);

		return $rsModulos;
	}

	public function getModulos($params = '')
	{
		$listaCampos =	[	'idmodulo'				=> 'mo.mod_id',
							'modulo_nombre'			=> 'mo.mod_nombre',
							'modulo_descripcion'	=> 'mo.mod_descripcion',
							'estado'       			=> 'mo.mod_estado'
						];

		$listaOperadores = ['eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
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
							'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

		$sql = new Fw_Ds_Select();

		$sql->select()
				->from(array('mo' => $this->tableName))
				->where('mo.mod_principal_id = :principal', array('principal' => 1), TRUE)
				->where('mo.mod_estado = :estado', array('estado' => 1), TRUE)
				->where('mo.mod_visible = :visible', array('visible' => 0), TRUE);

		$order = 'mo.mod_id DESC';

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
}