<?php
	
	//Entidad de DB:Webapp Table:ws_prp_forma_pago

	class Programacion_Ds_PrpFormaPago extends Fw_Ds_Ds
	{
		private $tableName = 'ws_prp_forma_pago';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}