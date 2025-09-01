<?php
	
	class Transportes_Ds_TransporteSeguimientoLocalizacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_SEGUIMIENTO_LOCALIZACION;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		
	}