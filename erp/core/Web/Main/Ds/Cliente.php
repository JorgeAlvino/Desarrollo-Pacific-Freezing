<?php
	
	//Entidad de DB:Webapp Table:ws_cliente

	class Main_Ds_Cliente extends Fw_Ds_Ds
	{
		private $tableName = TBL_CLIENTE;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		function getClientesCodigo($datoValor = '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['cl' => TBL_CLIENTE])
					->where('cli_emp_id = :emp_id',['emp_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], TRUE);
			
			if($datoValor != '')
			{
				$sql->where("CONCAT_WS(' ',cli_tdi_numero, cli_razon_social) LIKE :valor", array('valor' => '%'.$datoValor.'%'), TRUE);
			}

			$sql->prepare();

			$rsClientes = $sql->fetchAll();

			$rsFormated = [];

			if($rsClientes !== FALSE)
			{
				foreach($rsClientes as $item)
				{
					$rsFormated[] = ['id' => $item['cli_id'],
													 'codigo' => $item['cli_codigo'],
													 'codigo_cliente' => $item['cli_tdi_numero'].' - '.$item['cli_razon_social'],
													 'nombre' => $item['cli_razon_social']													 
													];
				}
			}

			return $rsFormated;
		}
	}