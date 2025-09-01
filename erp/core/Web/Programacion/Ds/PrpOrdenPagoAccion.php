<?php
	
	//Entidad de DB:Webapp Table:ws_prp_orden_pago_accion

	class Programacion_Ds_PrpOrdenPagoAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRP_ORDEN_PAGO_ACCION; 

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}