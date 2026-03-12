<?php
	
	//Entidad de DB:Webapp Table:ws_empresa_organizacion

	class Empresas_Ds_EmpresaOrganizacion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_empresa_organizacion';
		private $depPrimary = 'ws_empresa';
		private $tableId = 'emo_id';
		private $tableEstado = 'emo_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos){

			$params = json_decode($datos['params']);

			$listaCampos = [
				'emo_id' => '_emo.emo_id',
				'emo_emp_id' => '_emo.emo_emp_id',
				'emo_loc_id' => '_emo.emo_loc_id',
				'emo_estado' => '_emo.emo_estado',
			];

            $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'empresa' => $jsonJoin->empresa ?? false,
				'localidad' => $jsonJoin->localidad ?? false,
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_emo' => $this->tableName]);

			if($joins['empresa']){ $sql->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _emo.emo_emp_id'); }

			if($joins['localidad']){ $sql->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _emo.emo_loc_id'); }
			
			return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

		}

		protected function _prepare($type = '', $listDatos = [])
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('eo' => $this->tableName))
					->joinInner(array('em' => $this->depPrimary), 'eo.emo_emp_id = em.emp_id', array('emp_id', 'emp_codigo', 'emp_nombre'));
					
			if(is_array($listDatos))
			{
				foreach($listDatos as $key => $val)
				{
					$sql->where($key . ' = ?', $val);
				}
			}
			
			$sql->prepare();
			
			switch ($type)
			{
				case 'val':
					if($sql->fetchRow())
					{
						return true;
					}
					else
					{
						return false;
					}
				break;
				
				case 'row':
					return $sql->fetchRow();
				break;
				
				case 'all':
					return $sql->fetchAll();
				break;

				default:
					return false;
				break;
			}
		}

		public function rowExists($lisDatos = [])
		{
			return $this->_prepare('val', $lisDatos);
		}

		public function getRow($lisDatos = [])
		{
			return $this->_prepare('row', $lisDatos);
		}

		public function getLista($idEmpresa = '')
		{
			if($idEmpresa != '')
			{				
				$rsEmpresaOrganizaciones = $this->getAll(array('emo_estado' => 1, 'emo_emp_id' => $idEmpresa));

				$rsFormated = array();

				if($rsEmpresaOrganizaciones !== FALSE)
				{
					foreach($rsEmpresaOrganizaciones as $item)
					{
						$rsFormated[] = array('id' => $item['emo_id'], 'nombre' => $item['emo_organizacion']);
					}
				}
			}

			return $rsFormated;
		}
	}