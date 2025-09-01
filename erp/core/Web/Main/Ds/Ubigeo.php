<?php
	
	//Entidad de DB:Webapp Table:ws_ubigeo

	class Main_Ds_Ubigeo extends Fw_Ds_Ds
	{
		private $tableName = 'ws_ubigeo';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getListaNivel($nivel = 1)
		{
			if($nivel != '')
			{
				$rsUbigeo = $this->getAll(['ubg_nivel' => $nivel]);

				return $rsUbigeo;
			}
		}
	}