<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_complemento

	class Documentos_Ds_DcnDocumentoDcnComplemento extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_documento_ws_dcn_complemento';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getDocumentosComplementos($idDocumento = '')
		{
			if($idDocumento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['dc' => $this->tableName])
						->joinLeft(['co' => TBL_DCN_COMPLEMENTO], 'dc.dcp_cmp_id = co.cmp_id')
						->where('dcp_dcu_id = :documento', ['documento' => $idDocumento], TRUE)
						->where('dcp_eliminado = :eliminado', ['eliminado' => 0], TRUE);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return FALSE;
		}
	}