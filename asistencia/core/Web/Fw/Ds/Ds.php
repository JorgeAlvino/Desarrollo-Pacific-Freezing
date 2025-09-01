<?php

	//Clase que interacciona con el DB: Wenbapp via class Select

	class Fw_Ds_Ds
	{
		protected $table = '';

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

			if(is_array($arrayValues) && count($arrayValues) > 0 && is_array($arrayWhere) && count($arrayWhere) > 0)
			{
				$valorRespuesta = $db->updateAsDict($this->table, $arrayValues, $arrayWhere);
			}
			else
			{
				throw new Exception("No se han definido los valores para la actualización", 1);				
			}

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
	}