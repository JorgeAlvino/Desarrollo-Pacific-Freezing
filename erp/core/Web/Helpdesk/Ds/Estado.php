<?php
	
	//Entidad de DB:Webapp Table:ws_helpdesk_estado

	class Helpdesk_Ds_Estado extends Fw_Ds_Ds
	{
		private $tableName = 'ws_helpdesk_estado';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getListaEstados()
		{
			$rsEstados = $this->getAll(['hes_estado' => 1]);

			return $rsEstados;
		}
	}