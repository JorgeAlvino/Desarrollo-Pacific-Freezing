<?php
	
	//Entidad de DB:Webapp Table:ws_empresa_organizacion

	class Empresas_Ds_EmpresaOrganizacion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_empresa_organizacion';
		private $depPrimary = 'ws_empresa';

		function __construct()
		{
			$this->table = $this->tableName;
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