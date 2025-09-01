<?php
	
	//Entidad de DB:Webapp Table:ws_requerimiento_detalle

	class Requerimientos_Ds_RequerimientoDetallePedidoDetalle extends Fw_Ds_Ds
	{
		private $tableName = TBL_REQUERIMIENTO_DETALLE_PEDIDO_DETALLE;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}