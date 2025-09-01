<?php
	
	//Entidad de DB:Webapp Table: ws_prp_programacion_detalle_ws_prp_remitente_cuenta

	class Programacion_Ds_PrpProgramacionDetallePrpRemitenteCuenta extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRP_PROGRAMACION_DETALLE_PRP_REMITENTE_CUENTA;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getCuentasPorIdProgramacionItem($idProgramacionItem = '')
		{
			if($idProgramacionItem != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pc' => $this->tableName])
						->joinLeft(['pr' => TBL_PRP_REMITENTE_CUENTA], 'pc.pre_prc_id = pr.prc_id')
						->joinLeft(['ef' => TBL_ENTIDAD_FINANCIERA], 'pr.prc_efi_id = ef.efi_id')
						->joinLeft(['ti' => TBL_FCT_TIPO_MONEDA], 'pr.prc_tim_id = ti.tim_id')
						->joinLeft(['cu' => TBL_TIPO_CUENTA], 'pr.prc_tcu_id = cu.tcu_id')
						->where('pc.pre_pgd_id = :idProgramacionItem',['idProgramacionItem' => $idProgramacionItem], TRUE);

				$sql->prepare();

				$rsCuentas = $sql->fetchAll();

				return $rsCuentas;
			}

			return [];
		}
	}