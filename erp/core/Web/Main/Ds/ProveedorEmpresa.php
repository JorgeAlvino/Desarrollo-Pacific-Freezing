<?php
	
	//Entidad de DB:Webapp Table:ws_proveedor_ws_empresa
	//Dependencias: ws_proveedor y ws_empresa

	class Main_Ds_ProveedorEmpresa extends Fw_Ds_Ds
	{
		protected $tableName = 'ws_proveedor_ws_empresa';
		protected $depPrimary = 'ws_proveedor';
		protected $depSecondary = 'ws_empresa';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		protected function _prepare($type = '', $lisDatos = [])
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('pe' => $this->tableName), array('pve_id','pve_alias'))
					->joinInner(array('pr' => $this->depPrimary), 'pe.pve_prv_id = pr.prv_id', array('prv_id', 'prv_codigo', 'prv_nombre'))
					->joinInner(array('em' => $this->depSecondary), 'pe.pve_emp_id = em.emp_id',array('emp_id', 'emp_nombre'));
				
			if(is_array($lisDatos))
			{
				foreach($lisDatos as $key => $val)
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

	}