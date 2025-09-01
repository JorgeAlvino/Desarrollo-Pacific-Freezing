<?php
	
	//Entidad de DB:Webapp Table:ws_fct_documento_certificacion

	class Facturacion_Ds_FctDocumentoCertificacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_DOCUMENTO_CERTIFICACION;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getUltimo($idDocumento = '')
		{
			if($idDocumento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['dc' => $this->tableName])
						->where('dcr_doc_id = ?', $idDocumento)
						->order('dcr_id DESC');

				$sql->prepare();

				 return $sql->fetchRow();
			}

			return FALSE;
		}
	}