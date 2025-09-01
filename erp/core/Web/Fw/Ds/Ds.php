<?php

	//Clase que interacciona con el DB: Wenbapp via class Select

	class Fw_Ds_Ds
	{
		protected $table = '';
		private $listaOperadores = [
			
					'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
					'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
					'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
					'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
					'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
					'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
					'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
					'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
					'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
					'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
					'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
					'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
					'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
					'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
					
				];
		
		public function rowExists($data = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				if(is_array($data) && count($data) > 0)
				{					
					$sql = new Fw_Ds_Select();

					$sql->select()
							->from($this->table)
							->where(key($data).' = ?', $data[key($data)]);

					$sql->prepare();

					if($sql->fetchRow())
					{
						return true;
					}
					else
					{
						return false;
					}
				}
				else
				{
					throw new Exception("Datos de la consulta no definidas", 1);					
				}
			}

			return false;
		}

		public function getRow($listDatos = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from($this->table);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' = ?', $val);
					}
								
					//echo $sql->query();
					$sql->prepare();

					return $sql->fetchRow();
				}
			}

			return false;
		}
		
		public function getRowNuevo($listDatos = [], $listSelect = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{

				$sql = new Fw_Ds_Select();

				$sql->select()
					->from(['_table' => $this->table], $listSelect);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' ?', $val);
					}
								
					//echo $sql->query();
					$sql->prepare();

					return $sql->fetchRow();
				}
			}

			return false;
		}

		public function getAllNuevo($listDatos = [], $listSelect = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
					->from(['_table' => $this->table], $listSelect);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' ?', $val);
					}
				}				
				else
				{
					$sql->where('?', 1);
				}
				
				$sql->prepare();

				return $sql->fetchAll();
			}
		}



		public function getAll($listDatos = [])
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from($this->table);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' = ?', $val);
					}
				}				
				else
				{
					$sql->where('?', 1);
				}
				
				$sql->prepare();

				return $sql->fetchAll();
			}
		}

		public function getAllInOrder($listDatos = [], $order = '')
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from($this->table);

				if(is_array($listDatos) && count($listDatos) > 0)
				{
					foreach($listDatos as $key => $val)
					{
						$sql->where($key . ' = ?', $val);
					}
				}				
				else
				{
					$sql->where('?', 1);
				}
				$sql->order($order);
				$sql->prepare();

				return $sql->fetchAll();
			}
		}

		public function insert($arrayValues = [])
		{
			global $db;

			$idInserted = false;

			if(is_array($arrayValues) && count($arrayValues) > 0)
			{
				$db->insertAsDict($this->table, $arrayValues);

				$idInserted = $db->lastInsertId();
			}
			else
			{
				throw new Exception("No se han definido valores de insersión", 1);				
			}

			return $idInserted;
		}

		  public function update($arrayValues = [], $arrayWhere = [])
    {
        global $db;

        $valorRespuesta = false;

        //if (is_array($arrayValues) && count($arrayValues) > 0 && is_array($arrayWhere) && count($arrayWhere) > 0) {
            $valorRespuesta = $db->updateAsDict($this->table, $arrayValues, $arrayWhere);
        //} else {
          //  throw new Exception("No se han definido los valores para la actualización", 1);
        //}

        return $valorRespuesta;
    }

		public function delete($stringWhere = '')
		{
			global $db;

			$valorRespuesta = false;

			if($stringWhere != '')
			{
				$valorRespuesta = $db->delete($this->table, $stringWhere);
			}
			else
			{
				throw new Exception("No se han definido los valores para eliminar", 1);				
			}

			return $valorRespuesta;
		}
		
		public function params($order = '', $sql = '', $params = '', $listaCampos = []){
			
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
									
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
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
								
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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
									
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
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
								
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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





		/**
		 * Método para aplicar filtros y ordenes a la consulta
		 * @param string $order
		 * @param object $sql
		 * @param array $params
		 * @param array $listaCampos
		 * @return array
		 */


		public function paramsNuevo($order = '', $sql = '', $params = '', $listaCampos = []){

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
									
									$iValFilter = $iFilter->value;
										
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
								}
								
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
								
							} else {
								
								$valFilter = $filter->value;
									
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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
									
									$iValFilter = $iFilter->value;
										
									$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
									$iValWhere[$iFilter->field . $iKey] = sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
									
								}
								
								$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
								
							} else {
								
								$valFilter = $filter->value;
									
								$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
								$valWhere[$filter->field . $key] = sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
								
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

			if ($params != '' && is_array($params)) {
				
				if (is_object($params[0])) {
					
					$sql->limit($params[0]->skip, ($params[0]->pageSize) ? $params[0]->pageSize + 1 : $params[0]->pageSize ); // Se suma +1 para descartar el registro 51 si es que existe
					
				}
				
			}

			$sql->prepare();

			$result = $sql->fetchAll();

			$indice = count($result); // 51 (array_key_last($result) === NULL) ? NULL : array_key_last($result) + 1;

			if ($indice > $params[0]->pageSize && $params[0]->pageSize) { // Si hay más de 50 registros, descarta el registro 51
				$resultNuevo = array_slice($result, 0, 50); // Descarta el registro 51
			} else {
				$resultNuevo = $result;
			}

			$total = $params[0]->skip + $indice; // No suma +1 (última página)

			return ['rs' => $resultNuevo, 'total' => $total];
			
		}



		// public function paramsNuevo($order = '', $sql = '', $params = '', $listaCampos = [])
		// {
		// 	if ($this->shouldApplyFilters($params)) {
		// 		$this->applyFilters($sql, $params[0]->filter, $listaCampos);
		// 		$this->applySorting($sql, $params[0]->sort ?? null, $order, $listaCampos);
		// 	} else {
		// 		$sql->order($order);
		// 	}

		// 	$sql->prepare();

		// 	if ($this->shouldApplyPagination($params)) {
		// 		$sql->limit($params[0]->skip, $params[0]->pageSize);
		// 		$sql->prepare();
		// 	}

		// 	// var_dump($sql);
		// 	// exit();

		// 	$result = $sql->fetchAll();
		// 	$total = $this->calculateTotal($result, $params);

		// 	return ['rs' => $result, 'total' => $total];
		// }

		// private function shouldApplyFilters($params): bool
		// {
		// 	return $params != '' && is_array($params) && is_object($params[0]->filter ?? null);
		// }

		// private function shouldApplyPagination($params): bool
		// {
		// 	return $params != '' && is_array($params) && is_object($params[0] ?? null);
		// }

		// private function applyFilters($sql, $filter, $listaCampos): void
		// {
		// 	if (!is_object($filter) || empty($filter->filters)) {
		// 		return;
		// 	}

		// 	$where = [];
		// 	$valWhere = [];

		// 	foreach ($filter->filters as $key => $filterItem) {
		// 		if (!empty($filterItem->filters)) {
		// 			$this->applyNestedFilter($sql, $filterItem, $listaCampos);
		// 		} else {
		// 			$this->addSimpleFilter($filterItem, $key, $where, $valWhere, $listaCampos);
		// 		}
		// 	}

		// 	if (!empty($where)) {
		// 		$expWhere = implode(' ' . $filter->logic . ' ', $where);
		// 		$this->applyWhereClause($sql, $filter->logic, $expWhere, $valWhere);
		// 	}
		// }

		// private function applyNestedFilter($sql, $filter, $listaCampos): void
		// {
		// 	$iWhere = [];
		// 	$iValWhere = [];

		// 	foreach ($filter->filters as $iKey => $iFilter) {
		// 		$iValFilter = $iFilter->value;
		// 		$iWhere[] = sprintf($this->listaOperadores[$iFilter->operator]['expr'], 
		// 						$listaCampos[$iFilter->field], 
		// 						$iFilter->field . $iKey);
		// 		$iValWhere[$iFilter->field . $iKey] = 
		// 			sprintf($this->listaOperadores[$iFilter->operator]['val'], $iValFilter);
		// 	}

		// 	$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
		// 	$this->applyWhereClause($sql, $filter->logic, $iExpWhere, $iValWhere);
		// }

		// private function addSimpleFilter($filter, $key, &$where, &$valWhere, $listaCampos): void
		// {
		// 	$valFilter = $filter->value;
		// 	$where[] = sprintf($this->listaOperadores[$filter->operator]['expr'], 
		// 					$listaCampos[$filter->field], 
		// 					$filter->field . $key);
		// 	$valWhere[$filter->field . $key] = 
		// 		sprintf($this->listaOperadores[$filter->operator]['val'], $valFilter);
		// }

		// private function applyWhereClause($sql, $logic, $condition, $bindings): void
		// {
		// 	if (strtolower($logic) === 'or') {
		// 		$sql->where($condition, $bindings, true);
		// 	} else {
		// 		$sql->where($condition, $bindings, true);
		// 	}
		// }

		// private function applySorting($sql, $sort, $defaultOrder, $listaCampos): void
		// {
		// 	if (is_array($sort)) {
		// 		$orders = array_map(function($item) use ($listaCampos) {
		// 			return $listaCampos[$item->field] . ' ' . $item->dir;
		// 		}, $sort);

		// 		if (!empty($orders)) {
		// 			$sql->order(implode(', ', $orders));
		// 			return;
		// 		}
		// 	}

		// 	$sql->order($defaultOrder);
		// }

		// private function calculateTotal(array $result, $params): int
		// {
		// 	$indice = array_key_last($result);
		// 	$baseTotal = ($indice === null) ? 0 : $indice + 1;

		// 	if ($this->shouldApplyPagination($params)) {
		// 		$total = $params[0]->skip + $baseTotal;
		// 		return ($total >= 50) ? $total + 1 : $total;
		// 	}

		// 	return $baseTotal;
		// }
	}