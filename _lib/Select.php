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


class Select
{
	protected $_type = ''; // e: modo expresion; f: modo formateado;
	protected $_formTable = array();
	protected $_cols = array();
	protected $_joins = array();
	protected $_wheres = array();
	protected $_valWheres = array();
	protected $_groups = array();
	protected $_orders = array();
	protected $_limitOffset = array();
	protected $_sql = '';

	protected $_cnx='';

	protected $_debug=false;


	public function __construct($cnx = '')
	{
	  if($cnx=='')
	  {
	    global $db;

	    $this->_cnx=$db;
	  }else{
	    $this->_cnx=$cnx;
	  }

		$this->select();
	}

	public function __toString()
	{
		$this->_prepare('f');
		return $this->_sql;
	}

	public function debug()
	{
	  $this->_debug=true;
	  return $this;
	}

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

	protected function _join($join, $table, $condition='', $cols='')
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

	protected function _where($operator = 'AND', $expr, $val, $mult = FALSE)
	{

		if($expr != '' && (/*$val != '' && */!is_array($val)))
		{
			if(in_array(gettype($val),['integer','double']))
			{
				$valFormat = $val;
			}
			else
			{
				//$valFormat = "'" . (string)$val . "'";
				
				
				if(defined('MYSQL_COROUTINE'))
				{
        
          if(MYSQL_COROUTINE===true)
          {
            $valFormat = "'" . (string)$val . "'";
          }
          
				}else{
				  
				  $valFormat = $this->_cnx->escapeString($val);
				  
				}
          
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

	public function _order($col)
	{
		if($col != '')
		{
			$this->_orders[] = $col;
		}
	}

	public function _group($col)
	{
		if($col != '')
		{
			$this->_groups[] = $col;
		}
	}

	protected function _limit($offset, $rowcount)
	{

	  if(intval($rowcount)<=0)
	  {
	    $this->_limitOffset[] = $offset;
	  }else{
	    if(($offset != '' || $offset == 0) && $rowcount != '')
  		{
  			$this->_limitOffset[] = $offset;
  			$this->_limitOffset[] = $rowcount;
  		}
	  }


	}

	protected function _prepare($type)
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
					if($key!='')
					{
						$tmpCols[] = $key.'.*';
					}else{
						$tmpCols[] = '*';
					}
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

				if($type == 'e')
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
		  if(count($this->_limitOffset) ==1)
		  {
		    $this->_sql.= ' LIMIT 0,' . $this->_limitOffset[0];
		  }else{
			  $this->_sql.= ' LIMIT ' . $this->_limitOffset[0] . ', ' . $this->_limitOffset[1];
		  }
		}
	}

	public function from($table, $cols='')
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

		return $this;
	}

	public function joinInner($table, $condition, $cols='')
	{
		$this->_join('inner', $table, $condition, $cols);

		return $this;
	}

	public function joinLeft($table, $condition, $cols='')
	{
		$this->_join('left', $table, $condition, $cols);

		return $this;
	}

	public function joinRight($table, $condition, $cols)
	{
		$this->_join('right', $table, $condition, $cols);

		return $this;
	}

	public function where($exp, $val='', $mult = FALSE)
	{
		$this->_where('AND', $exp, $val, $mult);

		return $this;
	}

	public function whereOr($exp, $val, $mult = FALSE)
	{
		$this->_where('OR', $exp, $val, $mult);

		return $this;
	}

	public function order($col)
	{
		$this->_order($col);

		return $this;
	}

	public function group($col)
	{
		$this->_group($col);

		return $this;
	}

	public function limit($offset, $rowcount=0)
	{

		$this->_limit($offset, $rowcount);

		return $this;
	}

	public function limitPage($page, $pageSize)
	{
		if($page==1)
		{
			$offset=0;
		}else{
			$offset=($page-1)*$pageSize;
		}

		$this->_limit($offset, $pageSize);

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
		$this->_prepare('f');

		//return array('sql' => $this->_sql, 'data' => $this->_valWheres);
	}

	public function fetchRow()
	{


		$this->_prepare('f');

		if($this->_sql == '')
		{
			throw new Exception("No esta definida la expresión para la consulta", 1);
		}
		else
		{

			if($this->_debug)
		  {
		    print_r($this->_valWheres);
		    echo $this->_sql;
		  }

			
		  if (defined('USE_ZEND_DB')) {
        if(USE_ZEND_DB==true)
        {


          $stmt = $this->_cnx->query($this->_sql);

          $stmt->setFetchMode(Zend_Db::FETCH_OBJ);

          $result = $stmt->fetchAll();

          $record =  $result[0];
        }
        
		  }elseif(defined('MYSQL_COROUTINE')){
        
        if(MYSQL_COROUTINE===true)
        {
          
          $db = new co\MySQL();
          $server = array(
              'host' => CORO_SERVER_MYSQL,
              'user' => CORO_SERVER_MYSQL_USER,
              'password' => CORO_SERVER_MYSQL_PASSWORD,
              'database' => CORO_SERVER_MYSQL_DATABASE,
              'charset'=>'utf8'
          );
          
          
          $ret = $db->connect($server);
          $stmt = $db->prepare($this->_sql);
          
          $result = $stmt->execute();
          
          if(count($result)>0)
          {
            $record = (object)$result[0];
            
          }else{
            $record =false;
          }
          
          
          $db->close();
        }  
        
      }else{

			  $record = $this->_cnx->fetchOne($this->_sql, Phalcon\Db::FETCH_OBJ, $this->_valWheres);
      }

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

		$this->_prepare('f');

		if($this->_sql == '')
		{
			throw new Exception("No esta definida le expresión para la consulta", 1);
		}
		else
		{

		  if($this->_debug)
		  {
		    print_r($this->_valWheres);
		    echo $this->_sql;
		  }

		  if (defined('USE_ZEND_DB')) {
        if(USE_ZEND_DB==true)
        {

          $stmt = $this->_cnx->query($this->_sql);

          $stmt->setFetchMode(Zend_Db::FETCH_OBJ);

          $recordSet = $stmt->fetchAll();

        }
        
      }elseif(defined('MYSQL_COROUTINE')){
        
        if(MYSQL_COROUTINE===true)
        {
          
          $db = new co\MySQL();
          $server = array(
              'host' => CORO_SERVER_MYSQL,
              'user' => CORO_SERVER_MYSQL_USER,
              'password' => CORO_SERVER_MYSQL_PASSWORD,
              'database' => CORO_SERVER_MYSQL_DATABASE,
              'charset'=>'utf8',
              'fetch_mode' => true
          );
          
          
          $ret = $db->connect($server);
          $stmt = $db->prepare($this->_sql);
          
          $stmt->execute();
          
          while($ret = $stmt->fetch())
          {
            $recordSet[]=(object)$ret;
          }
          
          $db->close();
        }
        
      }else{

			  $recordSet = $this->_cnx->fetchAll($this->_sql, Phalcon\Db::FETCH_OBJ, $this->_valWheres);
      }

			return $recordSet;
		}
	}
	
	
	
}
