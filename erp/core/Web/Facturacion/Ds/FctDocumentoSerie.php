<?php
	
	//Entidad de DB:Webapp Table:ws_fct_documento_ws_fct_serie

	class Facturacion_Ds_FctDocumentoSerie extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_DOCUMENTO_SERIE;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getSerie($idDocumentoSerie = '')
		{
			if($idDocumentoSerie != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ds' => TBL_FCT_DOCUMENTO_SERIE])
						->joinLeft(['sr' => TBL_FCT_SERIE], 'ds.dos_fsr_id = sr.fsr_id')
						->where('dos_id = ?', $idDocumentoSerie);

				$sql->prepare();

				return $sql->fetchRow();
			}

			return FALSE;
		}

		public function getListadoSeries($idEmpresa = '', $idDocumento = '')
		{
			if($idEmpresa != '' && $idDocumento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ds' => TBL_FCT_DOCUMENTO_SERIE])
						->joinLeft(['sr' => TBL_FCT_SERIE], 'ds.dos_fsr_id = sr.fsr_id')
						->where('dos_tdd_id = ?', $idDocumento)
						->where('dos_emp_id = ?', $idEmpresa);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return FALSE;
		}
	}