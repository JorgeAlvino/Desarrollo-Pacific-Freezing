<?php
	
	//Entidad de DB:Webapp Table:ws_fct_documento_detalle

	class Facturacion_Ds_FctDocumentoDetalle extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_DOCUMENTO_DETALLE;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getDetalle($idFctDocumento = '')
		{
			if($idFctDocumento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['dd' => TBL_FCT_DOCUMENTO_DETALLE])
						->joinLeft(['ai' => TBL_FCT_TIPO_AFECTACION_IGV], 'dd.dod_tai_id = ai.tai_id')
						->joinLeft(['tu' => TBL_FCT_TIPO_UNIDAD_MEDIDA_COMERCIAL], 'dd.dod_tun_id = tu.tun_id')
						->where('dd.dod_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('dd.dod_doc_id = :doc_id', ['doc_id' => $idFctDocumento], TRUE);
				
				$sql->prepare();

				$rsFctDocumentoDetalle = $sql->fetchAll();

				if($rsFctDocumentoDetalle !== FALSE)
				{
					return $rsFctDocumentoDetalle;
				}

			}

			return FALSE;
		}
	}