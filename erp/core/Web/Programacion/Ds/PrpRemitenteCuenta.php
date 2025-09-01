<?php
	
	//Entidad de DB:Webapp Table:ws_prp_remitente_cuenta

	class Programacion_Ds_PrpRemitenteCuenta extends Fw_Ds_Ds
	{
		private $tableName = 'ws_prp_remitente_cuenta';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getCuentasPorRuc($ruc = '')
		{
			if($ruc != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['rc' => $this->tableName])
						->joinLeft(['ef' => TBL_ENTIDAD_FINANCIERA], 'rc.prc_efi_id = ef.efi_id')
						->joinLeft(['ti' => TBL_FCT_TIPO_MONEDA], 'rc.prc_tim_id = ti.tim_id')
						->joinLeft(['cu' => TBL_TIPO_CUENTA], 'rc.prc_tcu_id = cu.tcu_id')
						->where('rc.prc_ws_ruc = :ruc', ['ruc' => $ruc], TRUE);

				$sql->prepare();

				$rsCuentas = $sql->fetchAll();

				return $rsCuentas;
			}

			return FALSE;
		}
	}