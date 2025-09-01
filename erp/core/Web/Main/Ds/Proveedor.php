<?php
	
	//Entidad de DB:Webapp Table:ws_proveedor

	class Main_Ds_Proveedor extends Fw_Ds_Ds
	{
		private $tableName = 'ws_proveedor';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		function getClientesCodigo($datoValor = '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['pe' => 'ws_proveedor_ws_empresa'])
					->joinLeft(['pr' => 'ws_proveedor'], 'pe.pve_prv_id = pr.prv_id')
					//->where('pe.pve_emp_id = :emp_id')
					->where('pe.pve_emp_id = :emp_id',['emp_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], TRUE);


			/*$sql->select()
					->from(['cl' => 'ws_proveedor'])
					->where('cli_emp_id = :emp_id',['emp_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], TRUE);*/
			
			if($datoValor != '')
			{
				$sql->where("CONCAT_WS(' ',prv_ruc, prv_nombre) LIKE :valor", array('valor' => '%'.$datoValor.'%'), TRUE);
			}

			$sql->prepare();

			$rsClientes = $sql->fetchAll();

			$rsFormated = [];

			if($rsClientes !== FALSE)
			{
				foreach($rsClientes as $item)
				{
					$rsFormated[] = ['id' => $item['prv_id'],
													 'codigo' => $item['prv_ruc'],
													 'codigo_cliente' => $item['prv_ruc'].' - '.$item['prv_nombre'],
													 'nombre' => $item['prv_nombre']													 
													];
				}
			}

			return $rsFormated;
		}
	}