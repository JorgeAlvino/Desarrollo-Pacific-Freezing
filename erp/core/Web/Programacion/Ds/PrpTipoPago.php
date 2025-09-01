<?php
	
	//Entidad de DB:Webapp Table:ws_prp_tipo_pago

	class Programacion_Ds_PrpTipoPago extends Fw_Ds_Ds
	{
		private $tableName = 'ws_prp_tipo_pago';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}