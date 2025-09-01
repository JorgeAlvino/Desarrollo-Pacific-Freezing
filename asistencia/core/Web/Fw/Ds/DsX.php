<?php

	//Clase que interacciona con el DB: Wenbapp via Phalcon

	class Fw_Ds_Ds
	{
		public static $table = '';
		public static $alias = '';
		public static $pk = '';
		public static $fkPrimary = '';
		public static $fkSecondary = '';
		public static $tablePrimary = '';
		public static $aliasPrimary ='';
		public static $pkPrimary = '';
		public static $tableSecondary = '';
		public static $aliasSecondary = '';
		public static $pkSecondary = '';

		const INNER_JOIN = ' inner join ';
		const LEFT_JOIN = ' left join ';
		const RIGHT_JOIN = ' right join ';

		public function rowsExists($stringWhere, $listDatos)
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				if($stringWhere != '' && is_array($listDatos))
				{					
					$sql = 'select * from ' . $this->table . ' where ' . $stringWhere;

					$record = $db->fetchOne($sql, Phalcon\Db::FETCH_ASSOC, $listDatos);

					if($record)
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
					throw new Exception("No esta definido el ID de comparación", 1);					
				}
			}

			return false;
		}

		public function insert($arrayValues)
		{
			global $db;

			$idInserted = false;

			if(is_array($arrayValues))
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

		public function fetchAll()
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = 'select * from ' . $this->table . ' where ?';

				$recodset =$db->fetchAll($sql, Phalcon\Db::FETCH_ASSOC, array(1));

				return $recodset;
			}
		}

		public function fetchRow($stringWhere, $listDatos)
		{
			global $db;

			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				if($stringWhere != '' && is_array($listDatos))
				{					
					$sql = 'select * from ' . $this->table . ' where ' . $stringWhere;

					$record = $db->fetchOne($sql, Phalcon\Db::FETCH_ASSOC, $listDatos);

					if($record)
					{
						return $record;
					}
					else
					{
						return false;
					}
				}
				else
				{
					throw new Exception("No esta definido el ID de comparación", 1);					
				}
			}

			return false;
		}

		protected function _fetchRow($stringWhere, $listDatos, $join = '') //Joins
		{
			global $db;

			if($this->table == '' || $this->alias == '' || $this->tablePrimary == '' || $this->aliasPrimary == '' || $this->tableSecondary == '' || $this->aliasSecondary == '')
			{
				throw new Exception("No se han definido los valores necesario para el método", 1);				
			}
			else
			{
				if($stringWhere != '' && is_array($listDatos))
				{
					$sql = 'select * from '.$this->table.' as '.$this->alias;
					
					if($join != '')
					{
						switch ($join)
						{
							case 'INNER_JOIN':
								$useJoin = self::INNER_JOIN;
							break;

							case 'LEFT_JOIN':
								$useJoin = self::LEFT_JOIN;

							case 'RIGHT_JOIN':
								$useJoin = self::RIGHT_JOIN;
							break;							
						}

						$sql.= ' '.$useJoin.$this->tablePrimary.' as '.$this->aliasPrimary.' on '.$this->alias.'.'.$this->fkPrimary.' = '.$this->aliasPrimary.'.'.$this->pkPrimary.$useJoin.$this->tableSecondary.' as '.$this->aliasSecondary.' on ' . $this->alias.'.'.$this->fkSecondary.' = '.$this->pkSecondary;
					}

					$sql.= ' where '. $stringWhere;					

					$record = $db->fetchOne($sql, Phalcon\Db::FETCH_ASSOC, $listDatos);

					if($record)
					{
						return $record;
					}
					else
					{
						return false;
					}
				}
				else
				{
					throw new Exception("No estan definidos los datos de consulta", 1);					
				}
			}

			return false;
		}

		/*private function _prepareWhere($arrayWhere, $operator = 'AND')
		{
			if(is_array($arrayWhere))
			{
				$listaCampos = array();

				foreach($arrayWhere as $clave => $valor)
				{
					if($clave == 'and' || $clave == 'or')
					{
						if(is_array($valor))
						{							
							$this->_prepareWhere($valor, $clave);
						}
					}
					else
					{
						$listaValores[] = $valor;

						$listaCampos[] = $clave;
					}
				}

				if(count($listaCampos) > 0)
				{
					$this->_stringWhere.= '(' . implode('glue', pieces)
				}

				$this->_stringWhere.= '';
			}
		}*/
	}

	/*
	array('and' => array('and' => array('campo1' => 'valor1', 'campo2' => 'valor2'),
											 'or' => array('and' => array('campo3' => 'valor3', 'campo4' => 'valor4'))))
	*/