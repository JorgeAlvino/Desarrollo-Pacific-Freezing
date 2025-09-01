<?php
	
	class Transportes_Ds_TransporteUnidadFileAdjunto extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_UNIDAD_FILE_ADJUNTO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}