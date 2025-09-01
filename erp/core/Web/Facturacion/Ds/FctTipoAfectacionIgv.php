<?php
	
	//Entidad de DB:Webapp Table:ws_fct_tipo_afectacion_igv

	class Facturacion_Ds_FctTipoAfectacionIgv extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_TIPO_AFECTACION_IGV;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}