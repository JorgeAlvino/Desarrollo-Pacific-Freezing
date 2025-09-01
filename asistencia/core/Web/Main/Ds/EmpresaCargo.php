<?php
	
	//Entidad de DB:Webapp Table:ws_empresa_cargo

	class Main_Ds_EmpresaCargo extends Fw_Ds_Ds
	{
		private $tableName = 'ws_empresa_cargo';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getLista()
		{
			$rsCargos = $this->getAll(/*array('emp_estado' => 1)*/);

			$rsFormated = array();

			if($rsCargos !== FALSE)
			{
				foreach($rsCargos as $item)
				{
					$rsFormated[] = array('id' => $item['emc_id'], 'nombre' => ucwords(mb_strtolower($item['emc_cargo'])));
				}
			}

			return $rsFormated;
		}
	}