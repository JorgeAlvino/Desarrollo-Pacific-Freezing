<?php
	
	//Entidad de DB:Webapp Table:ws_plan_cuenta_nacional

	class Main_Ds_PlanCuentaNacional extends Fw_Ds_Ds
	{
		private $tableName = TBL_PLAN_CUENTA_NACIONAL;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		function getPlanCuentaCodigo($datoValor = '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['pc' => TBL_PLAN_CUENTA_NACIONAL])
					->where('pcn_emp_id = :emp_id',['emp_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], TRUE)
					->where('pcn_nivel = :nivel', ['nivel' => 5], TRUE);
			
			if($datoValor != '')
			{
				$sql->where("CONCAT_WS(' ',pcn_codigo, pcn_descripcion) LIKE :valor", array('valor' => '%'.$datoValor.'%'), TRUE);
			}

			$sql->prepare();

			$rsPlanCuentas = $sql->fetchAll();

			$rsFormated = [];

			if($rsPlanCuentas !== FALSE)
			{
				foreach($rsPlanCuentas as $item)
				{
					$rsFormated[] = ['id' => $item['pcn_id'],
													 'codigo' => $item['pcn_codigo'],
													 'codigo_cuenta' => $item['pcn_codigo'].' - '.$item['pcn_descripcion'],
													 'cuenta' => $item['pcn_descripcion']													 
													];
				}
			}

			return $rsFormated;
		}
	}