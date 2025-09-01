<?php

	//Clase que interacciona con el DB: Wenbapp via class Select

	class Fw_Ds_DsCdn
	{
		private $_db = '';

		protected $table = '';

		function __construct($db = '')
		{
			if($db != '')
			{
				$this->_db = $db;
			}
			else
			{
				global $db;
				$this->_db = $db;
			}
		}

		public function rowExists($data = [])
		{
			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				if(is_array($data) && count($data) > 0)
				{					
					$sql = new Fw_Ds_Select($this->_db);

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
			if($this->table == '')
			{
				throw new Exception("No esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select($this->_db);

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

		public function getAll($listDatos = [])
		{
			if($this->table == '')
			{
				throw new Exception("NO esta definido el nombre de la Tabla", 1);				
			}
			else
			{
				$sql = new Fw_Ds_Select($this->_db);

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

		public function insert($arrayValues = [])
		{
			//var_dump($this->_db);
			$idInserted = false;

			if(is_array($arrayValues) && count($arrayValues) > 0)
			{
				$this->_db->insertAsDict($this->table, $arrayValues);

				$idInserted = $this->_db->lastInsertId();
			}
			else
			{
				throw new Exception("No se han definido valores de insersión", 1);				
			}

			return $idInserted;
		}

		public function update($arrayValues = [], $arrayWhere = [])
		{
			$valorRespuesta = false;

			if(is_array($arrayValues) && count($arrayValues) > 0 && is_array($arrayWhere) && count($arrayWhere) > 0)
			{
				$valorRespuesta = $this->_db->updateAsDict($this->table, $arrayValues, $arrayWhere);
			}
			else
			{
				throw new Exception("No se han definido los valores para la actualización", 1);				
			}

			return $valorRespuesta;
		}

		public function delete($stringWhere = '')
		{
			$valorRespuesta = false;

			if($stringWhere != '')
			{
				$valorRespuesta = $this->_db->delete($this->table, $stringWhere);
			}
			else
			{
				throw new Exception("No se han definido los valores para eliminar", 1);				
			}

			return $valorRespuesta;
		}
	}