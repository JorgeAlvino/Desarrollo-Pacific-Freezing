<?php
	
	//Entidad de DB:Webapp Table:ws_empresa_area

	class Main_Ds_EmpresaArea extends Fw_Ds_Ds
	{
		private $tableName = 'ws_empresa_area';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getLista()
		{
			$rsAreas = $this->getAll(/*array('emp_estado' => 1)*/);

			$rsFormated = array();

			if($rsAreas !== FALSE)
			{
				foreach($rsAreas as $item)
				{
					$rsFormated[] = array('id' => $item['ema_id'], 'nombre' => ucwords(mb_strtolower($item['ema_area'])));
				}
			}

			return $rsFormated;
		}
	}