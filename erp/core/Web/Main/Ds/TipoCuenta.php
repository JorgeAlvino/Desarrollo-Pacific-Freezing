<?php
	
	//Entidad de DB:Webapp Table:ws_entidad_financiera

	class Main_Ds_TipoCuenta extends Fw_Ds_Ds
	{
		private $tableName = TBL_TIPO_CUENTA;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getAllBut($idTipoCuenta)
		{
			if($idTipoCuenta != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('tc' => $this->tableName))
						->where('tc.tcu_id <> ?', $idTipoCuenta);
						
				$sql->prepare();

				$rsRecord = $sql->fetchAll();

				return $rsRecord;
			}

			return FALSE;
		}
	}