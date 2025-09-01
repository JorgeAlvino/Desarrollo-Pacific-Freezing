<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_documento_sunat

	class Documentos_Ds_DcnDocumentoSunat extends Fw_Ds_Ds
	{
		private $tableName = TBL_DCN_DOCUMENTO_SUNAT;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function verificarDocumentoXmlGuardado($nombreArchivo = '')
		{
			if($nombreArchivo != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ds' => $this->tableName])
						->where('ds.dcs_nombre_archivo_xml = :nombreArchivo', ['nombreArchivo' => $nombreArchivo], TRUE)
						->where('ds.dcs_eliminado = :eliminado', ['eliminado' => 0], TRUE);

				$sql->prepare();

				if($sql->fetchRow() !== FALSE)
				{
					return TRUE;
				}
			}

			return FALSE;
		}

		public function verificarDocumentoCdrGuardado($nombreArchivo = '')
		{
			if($nombreArchivo != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ds' => $this->tableName])
						->where('ds.dcs_nombre_archivo_cdr = :nombreArchivo', ['nombreArchivo' => $nombreArchivo], TRUE)
						->where('ds.dcs_eliminado = :eliminado', ['eliminado' => 0], TRUE);

				$sql->prepare();

				if($sql->fetchRow() !== FALSE)
				{
					return TRUE;
				}
			}

			return FALSE;
		}
	}