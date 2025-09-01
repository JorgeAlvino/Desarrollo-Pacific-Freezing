<?php
/****

 Clase que interactura la Base de Datos: WebApp con Phalcon

Estructura de uso:

$sql = new Fw_Ds_Select();

$sql->select()
		->from(array('tbl' => 'table'),array('ss','sw'))
		->joinLeft(array('tb2' => 'table2'),'tb1 = tb2',array('asa', 'dd'))
		->joinInner(array('tb3' => 'table3'),'tb1 = tb2',array('asa', 'dd'))
		->where('sds.dssd = ?', 1)
		->where('assad = ?',3)
		->whereOr('asddasd = ?', 'as');

echo $sql->query();

$sql->prepare();

$record = $sql->fetchAll();

****/


class Fw_Ds_Select
{	
	private $_type = ''; // e: modo expresion; f: modo formateado;
	private $_formTable = array();
	private $_cols = array();
	private $_joins = array();
	private $_wheres = array();
	private $_valWheres = array();
	private $_groups = array();
	private $_orders = array();
	private $_limitOffset = array();
	private $_sql = '';

	public function select()
	{
		$this->_type = ''; // e: modo expresion; f: modo formateado;
		$this->_formTable = array();
		$this->_cols = array();
		$this->_joins = array();
		$this->_wheres = array();
		$this->_valWheres = array();
		$this->_groups = array();
		$this->_orders = array();
		$this->_limitOffset = array();
		$this->_sql = '';
		
		return $this;
	}

	protected function _join($join = '', $table = '', $condition = '', $cols = [])
	{
		$_join = '';

		switch ($join)
		{
			case 'inner':
				$_join = 'INNER JOIN';
			break;
			case 'left':
				$_join = 'LEFT JOIN';
			break;
			case 'right':
				$_join = 'RIGHT JOIN';
			break;
			
			default:
				throw new Exception("No esta definido el JOIN", 1);				
			break;
		}

		if(is_array($table) and $condition != '')
		{
			if(is_int(key($table)))
			{
				throw new Exception("Tiene que definir el alias de la tabla del JOIN", 1);					
			}
			else
			{
				if($table[key($table)] == '')
				{
					throw new Exception("Tiene que definir el nombre de la tabla del JOIN", 1);						
				}
				else
				{					
					if($cols != '' && is_array($cols))
					{
						$this->_cols[key($table)] = $cols;
					}
					else
					{
						$this->_cols[key($table)] = array();
					}
				}

				$this->_joins[] = array('join' => $_join,
																'alias' => key($table),
																'table' => $table[key($table)],
																'on' => $condition);
			}
		}
		else
		{
			throw new Exception("Datos del JOIN no estan definidos", 1);			
		}
	}

	protected function _where($operator = 'AND', $expr = '', $val = [], $mult = FALSE)
	{
		if($expr != '' || ($val != '' && !is_array($val)))
		{
			if(is_int($val))
			{
				$valFormat = $val;
			}
			else
			{
				$valFormat = "'" . $val . "'";
			}
			
			if($mult)
			{
				if(is_array($val))
				{
					if(count($val) > 1)
					{
						foreach($val as $vKey => $vVal)
						{
							$this->_valWheres[$vKey] = $vVal;
						}
					}
					else
					{
						$this->_valWheres[key($val)] = $val[key($val)];
					}
				}
			}
			else
			{
				$this->_valWheres[] = $val;
			}

			$_expr = str_replace('?', $valFormat, $expr);

			$this->_wheres[] = array('where' => $operator,
															 'expr' => $expr,
															 'expr_format' => $_expr);
		}
	}

	public function _order($col = '')
	{
		if($col != '')
		{
			$this->_orders[] = $col;
		}
	}

	public function _group($col = '')
	{
		if($col != '')
		{
			$this->_groups[] = $col;
		}
	}

	protected function _limit($offset = '', $rowcount = '')
	{
		if(($offset != '' || $offset == 0) && $rowcount != '')
		{
			$this->_limitOffset[] = $offset;
			$this->_limitOffset[] = $rowcount;
		}
	}

	protected function _prepare($type = 'e')
	{
		$this->_type = $type;

		$this->_sql = 'SELECT ';

		//Select_expr
		$lenCols = count($this->_cols);
		$countCols = 0;
		$tmpCols = array();

		if($lenCols > 0)
		{
			foreach($this->_cols as $key => $val)
			{
				$lenItems = count($val);

				if($lenItems > 0)
				{
					foreach($val as $sKey => $sVal)
					{
						if(is_int($sKey))
						{
							$tmpCols[] = $key.'.'.$sVal;
						}
						elseif(is_string($sKey))
						{
							$tmpCols[] = $sVal . ' AS '. $sKey;
						}
					}


				}
				else
				{
					$tmpCols[] = $key.'.*';					
				}
			}

			$this->_sql.= implode(', ', $tmpCols);

			$this->_sql.= ' ';
		}
		else
		{
			$this->_sql.= '* ';
		}

		//From expr

		$this->_sql.= 'FROM ';

		if(is_array($this->_formTable))
		{
			$this->_sql.= $this->_formTable[key($this->_formTable)] . ' AS ' . key($this->_formTable);			
		}
		else
		{
			$this->_sql.= $this->_formTable;
		}

		$this->_sql.= ' ';

		//JOIN expr
		$lenJoins = count($this->_joins);

		if($lenJoins > 0)
		{
			foreach($this->_joins as $key => $val)
			{
				$this->_sql.= $val['join'].' '.$val['table'].' AS '.$val['alias'].' ON '.$val['on'].' ';
			}
		}

		//WHERE expr
		$lenWheres = count($this->_wheres);
		$countWheres = 0;

		if($lenWheres > 0)
		{
			$this->_sql.= 'WHERE ';

			foreach($this->_wheres as $key => $val)
			{
				if($countWheres > 0)
				{
					$this->_sql.= $val['where'].' ';
				}

				if($this->_type == 'e')
				{
					$this->_sql.= '('.$val['expr'].') ';
				}
				else
				{					
					$this->_sql.= '('. $val['expr_format'].') ';
				}

				$countWheres++;
			}
		}

		//GROUP expr
		if(count($this->_groups) > 0)
		{
			$this->_sql.= 'GROUP BY ';

			$this->_sql.= implode(',', $this->_groups) . ' ';
		}

		//ORDER expr
		if(count($this->_orders) > 0)
		{
			$this->_sql.= 'ORDER BY ';
			$this->_sql.= implode(',', $this->_orders) . ' ';
		}

		//LIMIT expr
		if(count($this->_limitOffset) > 0)
		{
			$this->_sql.= ' LIMIT ' . $this->_limitOffset[0] . ', ' . $this->_limitOffset[1];
		}
	}

	public function from($table = '', $cols = [])
	{
		if($table == '' && !is_array($table))
		{
			throw new Exception("No esta definido el nombre de la Tabla", 1);			
		}
		else
		{
			if(is_array($table))
			{
				if(is_int(key($table)))
				{
					throw new Exception("Tiene que definir el alias de la tabla", 1);					
				}
				else
				{
					if($table[key($table)] == '')
					{
						throw new Exception("Tiene que definir el nombre de la tabla", 1);						
					}
					else
					{
						$this->_formTable = $table;

						if($cols != '' && is_array($cols)) //a tener en cuenta las expresiones OJO
						{
							$this->_cols[key($table)] = $cols;
						}
						else
						{
							$this->_cols[key($table)] = array();	
						}
					}
				}
			}
			else
			{
				$this->_formTable = $table;
			}
		}

		return $this;
	}

	public function joinInner($table = '', $condition = '', $cols = '')
	{
		$this->_join('inner', $table, $condition, $cols);

		return $this;
	}

	public function joinLeft($table = '', $condition = '', $cols = '')
	{
		$this->_join('left', $table, $condition, $cols);

		return $this;
	}

	public function joinRight($table = '', $condition = '', $cols = '')
	{
		$this->_join('right', $table, $condition, $cols);

		return $this;
	}

	public function where($exp = '', $val = '', $mult = FALSE)
	{
		$this->_where('AND', $exp, $val, $mult);

		return $this;
	}

	public function whereOr($exp = '', $val = '', $mult = FALSE)
	{
		$this->_where('OR', $exp, $val, $mult);

		return $this;
	}

	public function order($col = '')
	{
		$this->_order($col);

		return $this;
	}

	public function group($col = '')
	{
		$this->_group($col);

		return $this;
	}

	public function limit($offset = '', $rowcount = '')
	{
		$this->_limit($offset, $rowcount);

		return $this;
	}

	public function query()
	{
		$this->_prepare('f');
		//var_dump($this->_valWheres);
		return $this->_sql;
	}

	public function prepare()
	{
		$this->_prepare('e');

		//return array('sql' => $this->_sql, 'data' => $this->_valWheres);
	}

	public function fetchRow()
	{
		global $db;

		if($this->_sql == '')
		{
			throw new Exception("No esta definida la expresión para la consulta", 1);			
		}
		else
		{
			$record = $db->fetchOne($this->_sql, Phalcon\Db::FETCH_ASSOC, $this->_valWheres);
			
			if($record)
			{
				return $record;
			}
			else
			{
				return FALSE;
			}
		}
	}

	public function fetchAll()
	{
		global $db;
		
		if($this->_sql == '')
		{
			throw new Exception("No esta definida le expresión para la consulta", 1);			
		}
		else
		{
			$recordSet = $db->fetchAll($this->_sql, Phalcon\Db::FETCH_ASSOC, $this->_valWheres);

			return $recordSet;
		}
	}
}