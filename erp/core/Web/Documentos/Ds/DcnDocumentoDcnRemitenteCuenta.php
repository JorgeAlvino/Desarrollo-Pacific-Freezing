<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_documento_ws_dcn_remitente_cuenta

	class Documentos_Ds_DcnDocumentoDcnRemitenteCuenta extends Fw_Ds_Ds
	{
		private $tableName = TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getCuentasPorIdDocumento($idDocumento = '')
		{
			if($idDocumento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['dd' => $this->tableName])
						->joinLeft(['rc' => TBL_DCN_REMITENTE_CUENTA], 'dd.dre_drc_id = rc.drc_id')
						->joinLeft(['ef' => TBL_ENTIDAD_FINANCIERA], 'rc.drc_efi_id = ef.efi_id')
						->joinLeft(['ti' => TBL_FCT_TIPO_MONEDA], 'rc.drc_tim_id = ti.tim_id')
						->joinLeft(['cu' => TBL_TIPO_CUENTA], 'rc.drc_tcu_id = cu.tcu_id')
						->where('dd.dre_dcu_id = :iddocumento',['iddocumento' => $idDocumento], TRUE);

				$sql->prepare();

				$rsCuentas = $sql->fetchAll();

				return $rsCuentas;
			}

			return [];
		}
	}